<?php

/*
 * Copyright (c) 2024 - present nicholass003
 *        _      _           _                ___   ___ ____
 *       (_)    | |         | |              / _ \ / _ \___ \
 *  _ __  _  ___| |__   ___ | | __ _ ___ ___| | | | | | |__) |
 * | '_ \| |/ __| '_ \ / _ \| |/ _` / __/ __| | | | | | |__ <
 * | | | | | (__| | | | (_) | | (_| \__ \__ \ |_| | |_| |__) |
 * |_| |_|_|\___|_| |_|\___/|_|\__,_|___/___/\___/ \___/____/
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author  nicholass003
 * @link    https://github.com/nicholass003/
 *
 *
 */

declare(strict_types=1);

namespace Nicholass003\LittleBrother\Auth\Xbox;

use pocketmine\network\mcpe\NetworkSession;
use pocketmine\player\PlayerInfo;
use pocketmine\player\XboxLivePlayerInfo;
use pocketmine\scheduler\AsyncPool;
use function array_count_values;
use function array_filter;
use function count;
use function hash;
use function strcasecmp;
use function time;

final class XboxCodeLogin{
	private const REMEMBER_SECONDS = 43200;
	private const MAX_CODES = 100;
	private const MAX_CODES_PER_ADDRESS = 5;
	private const REASON = "Not authenticated";
	private const TRY_AGAIN = "Please join again in a few seconds";
	private const UNAVAILABLE = "Xbox Live could not be reached, please join again later";

	/** @var array<string, LoginCode> */
	private array $codes = [];

	/** @var array<string, XboxAccount> */
	private array $accounts = [];

	/** @var array<string, true> */
	private array $busy = [];

	/** @var array<string, string> */
	private array $addresses = [];

	public function __construct(
		private AsyncPool $asyncPool,
		private \Logger $logger,
		private string $clientId
	){}

	/** @param \Closure(XboxAccount) : void $onVerified */
	public function verify(NetworkSession $session, PlayerInfo $info, string $publicKey, bool $isEncrypted, \Closure $onVerified) : void{
		$this->removeExpired();
		//the handshake proves that the client owns the key, without encryption a login could be repeated from somewhere else
		$id = hash("sha256", $isEncrypted ? $publicKey : $publicKey . $session->getIp());

		$account = $this->accounts[$id] ?? null;
		if($account !== null && self::isAccountOf($account, $info)){
			$onVerified($account);
			return;
		}
		unset($this->accounts[$id]); //the player has changed the account in the game

		if(isset($this->busy[$id])){
			$session->disconnect(self::REASON, self::TRY_AGAIN);
		}elseif(!isset($this->codes[$id])){
			$this->requestCode($session, $id);
		}elseif($this->codes[$id]->nextCheck > time()){
			self::showCode($session, $this->codes[$id]);
		}else{
			$this->redeemCode($session, $info, $id, $this->codes[$id], $onVerified);
		}
	}

	private function requestCode(NetworkSession $session, string $id) : void{
		$address = $session->getIp();
		if(count($this->addresses) >= self::MAX_CODES || (array_count_values($this->addresses)[$address] ?? 0) >= self::MAX_CODES_PER_ADDRESS){
			$session->disconnect(self::REASON, "Too many players are signing in, please join again later");
			return;
		}
		$this->addresses[$id] = $address;
		$this->busy[$id] = true;
		$this->asyncPool->submitTask(new RequestCodeTask($this->clientId, function(LoginCode|string $code) use ($session, $id) : void{
			unset($this->busy[$id]);
			if($code instanceof LoginCode){
				$this->codes[$id] = $code;
				self::showCode($session, $code);
				return;
			}
			unset($this->addresses[$id]);
			$this->logger->error("No Xbox sign in code received: $code");
			$session->disconnect(self::REASON, self::UNAVAILABLE);
		}));
	}

	/** @param \Closure(XboxAccount) : void $onVerified */
	private function redeemCode(NetworkSession $session, PlayerInfo $info, string $id, LoginCode $code, \Closure $onVerified) : void{
		$this->busy[$id] = true;
		$code->nextCheck = time() + $code->interval;
		$this->asyncPool->submitTask(new RedeemCodeTask($this->clientId, $code->deviceCode, function(array|LoginStatus $result, string $error) use ($session, $info, $id, $code, $onVerified) : void{
			unset($this->busy[$id]);
			if($result === LoginStatus::WAITING){
				self::showCode($session, $code);
				return;
			}
			unset($this->codes[$id], $this->addresses[$id]);
			if($result === LoginStatus::ENDED){
				$session->disconnect(self::REASON, "The code is no longer valid, join again to get a new one");
				return;
			}
			if($result === LoginStatus::FAILED){
				$this->logger->warning("Xbox sign in failed: $error");
				$session->disconnect(self::REASON, self::UNAVAILABLE);
				return;
			}
			$account = new XboxAccount($result[0], $result[1], time() + self::REMEMBER_SECONDS);
			if(!self::isAccountOf($account, $info)){
				$session->disconnect(self::REASON, "You signed in as $account->gamertag, but the game uses " . $info->getUsername() . ". Join again to get a new code");
				return;
			}
			$this->accounts[$id] = $account;
			$onVerified($account);
		}));
	}

	private static function isAccountOf(XboxAccount $account, PlayerInfo $info) : bool{
		//bans and the whitelist were checked with the name of the client
		return strcasecmp($account->gamertag, $info->getUsername()) === 0 && (!$info instanceof XboxLivePlayerInfo || $info->getXuid() === $account->xuid);
	}

	private static function showCode(NetworkSession $session, LoginCode $code) : void{
		$session->disconnect(self::REASON, "Sign in with your Microsoft account to play:\n\n$code->url\nCode: $code->userCode\n\nThen join this server again.");
	}

	private function removeExpired() : void{
		$now = time();
		foreach($this->codes as $id => $code){
			if($code->expiresAt <= $now && !isset($this->busy[$id])){
				unset($this->codes[$id], $this->addresses[$id]);
			}
		}
		$this->accounts = array_filter($this->accounts, static fn(XboxAccount $account) => $account->expiresAt > $now);
	}
}
