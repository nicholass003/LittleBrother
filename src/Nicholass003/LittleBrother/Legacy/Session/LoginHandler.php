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

namespace Nicholass003\LittleBrother\Legacy\Session;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\LoginPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\PlayStatusPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Version\ProtocolVersion;
use pocketmine\network\mcpe\compression\ZlibCompressor;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\EntityEventBroadcaster;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\PacketBroadcaster;
use pocketmine\network\mcpe\PacketSender;
use pocketmine\network\mcpe\protocol\PacketPool;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use function preg_replace;
use function strlen;
use function substr;

final class LoginHandler{
	public const LOG_PREFIX = "[LittleBrother Legacy] ";

	/** @param \Closure(int) : PacketSender $senderFor */
	public function __construct(
		private Server $server,
		private LoginPolicy $policy,
		private Outbound $outbound,
		private PacketBroadcaster $packetBroadcaster,
		private EntityEventBroadcaster $entityEventBroadcaster,
		private TypeConverter $typeConverter,
		private \Closure $senderFor
	){}

	public function handle(int $sessionId, Connection $connection, LoginPacket $packet) : void{
		//the name comes from an anonymous client and must not reach the console as it is
		$name = substr(preg_replace('/[^\x20-\x7e]/', "?", $packet->username) ?? "", 0, 32);
		$this->server->getLogger()->info(self::LOG_PREFIX . "Login from \"$name\" ($connection->ip:$connection->port), protocol $packet->protocol1, skin " . strlen($packet->skin) . " bytes");

		if($packet->protocol1 !== ProtocolVersion::v45->value){
			$reply = new PlayStatusPacket();
			$reply->status = $packet->protocol1 < ProtocolVersion::v45->value ? PlayStatusPacket::LOGIN_FAILED_CLIENT : PlayStatusPacket::LOGIN_FAILED_SERVER;
			$this->outbound->reject($sessionId, $reply);
			return;
		}

		$result = $this->policy->evaluate($packet, $connection->ip, $connection->port);
		if(!$result instanceof PlayerInfo){
			$this->server->getLogger()->info(self::LOG_PREFIX . "Refused \"$name\": $result");
			$this->outbound->disconnect($sessionId, $result);
			return;
		}

		$success = new PlayStatusPacket();
		$success->status = PlayStatusPacket::LOGIN_SUCCESS;
		$this->outbound->send($sessionId, $success);
		$this->createSession($sessionId, $connection, $result);
	}

	//skips the modern login, a 0.14 client has no identity to verify and takes no part in
	//encryption or resource packs. The members set here are private in PocketMine-MP 5.51
	private function createSession(int $sessionId, Connection $connection, PlayerInfo $info) : void{
		$session = new NetworkSession(
			$this->server,
			$this->server->getNetwork()->getSessionManager(),
			PacketPool::getInstance(),
			($this->senderFor)($sessionId),
			$this->packetBroadcaster,
			$this->entityEventBroadcaster,
			ZlibCompressor::getInstance(),
			$this->typeConverter,
			$connection->ip,
			$connection->port
		);
		$connection->session = $session;
		try{
			$reflection = new \ReflectionClass(NetworkSession::class);
			foreach([
				"info" => $info,
				"loggedIn" => true,
				"cachedOfflinePlayerData" => $this->server->getOfflinePlayerData($info->getUsername())
			] as $property => $value){
				$reflection->getProperty($property)->setValue($session, $value);
			}
			$session->setHandler(null);
			$reflection->getMethod("createPlayer")->invoke($session);
		}catch(\Throwable $e){
			$this->server->getLogger()->logException($e);
			$session->disconnect("Failed to create the player");
		}
	}
}