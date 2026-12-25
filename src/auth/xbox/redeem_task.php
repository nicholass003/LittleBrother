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

use pocketmine\scheduler\AsyncTask;
use function in_array;
use function is_array;
use function is_string;

final class RedeemCodeTask extends AsyncTask{
	private const USER_URL = "https://user.auth.xboxlive.com/user/authenticate";
	private const XSTS_URL = "https://xsts.auth.xboxlive.com/xsts/authorize";
	private const RELYING_PARTY = "http://xboxlive.com";
	private const GRANT_TYPE = "urn:ietf:params:oauth:grant-type:device_code";
	private const WAITING_ERRORS = ["authorization_pending", "slow_down"];
	private const ENDED_ERRORS = ["authorization_declined", "expired_token", "bad_verification_code", "invalid_grant"];
	private const ON_COMPLETION = "completion";

	/** @param \Closure(array{string, string}|LoginStatus, string) : void $onCompletion */
	public function __construct(
		private string $clientId,
		private string $deviceCode,
		\Closure $onCompletion
	){
		$this->storeLocal(self::ON_COMPLETION, $onCompletion);
	}

	public function onRun() : void{
		//the tokens stay in here, only the account is passed on
		try{
			$this->setResult($this->redeem());
		}catch(\RuntimeException $e){
			$this->setResult(["error" => $e->getMessage()]);
		}
	}

	/** @return array<string, string> */
	private function redeem() : array{
		$application = LoginApplication::fromClientId($this->clientId);
		$token = XboxApi::postForm($application->tokenUrl, ["client_id" => $application->clientId, "grant_type" => self::GRANT_TYPE, "device_code" => $this->deviceCode]);
		if(!is_string($token["access_token"] ?? null)){
			return ["error" => is_string($token["error"] ?? null) ? $token["error"] : "no access token"];
		}
		$user = XboxApi::postJson(self::USER_URL, [
			"Properties" => ["AuthMethod" => "RPS", "SiteName" => "user.auth.xboxlive.com", "RpsTicket" => $application->ticketPrefix . $token["access_token"]],
			"RelyingParty" => "http://auth.xboxlive.com",
			"TokenType" => "JWT"
		]);
		if(!is_string($user["Token"] ?? null)){
			return ["error" => "no Xbox Live user token"];
		}
		$xsts = XboxApi::postJson(self::XSTS_URL, [
			"Properties" => ["SandboxId" => "RETAIL", "UserTokens" => [$user["Token"]]],
			"RelyingParty" => self::RELYING_PARTY,
			"TokenType" => "JWT"
		]);
		$account = $xsts["DisplayClaims"]["xui"][0] ?? null;
		if(!is_array($account) || !is_string($account["xid"] ?? null) || !is_string($account["gtg"] ?? null) || $account["xid"] === ""){
			return ["error" => "no Xbox profile, XErr " . (int) ($xsts["XErr"] ?? 0)];
		}
		return ["xuid" => $account["xid"], "gamertag" => $account["gtg"]];
	}

	public function onCompletion() : void{
		/** @var \Closure(array{string, string}|LoginStatus, string) : void $onCompletion */
		$onCompletion = $this->fetchLocal(self::ON_COMPLETION);
		/** @var array<string, string> $result */
		$result = $this->getResult() ?? [];
		if(isset($result["xuid"], $result["gamertag"])){
			$onCompletion([$result["xuid"], $result["gamertag"]], "");
			return;
		}
		$error = $result["error"] ?? "Unexpected answer";
		$onCompletion(match(true){
			in_array($error, self::WAITING_ERRORS, true) => LoginStatus::WAITING,
			in_array($error, self::ENDED_ERRORS, true) => LoginStatus::ENDED,
			default => LoginStatus::FAILED
		}, $error);
	}
}
