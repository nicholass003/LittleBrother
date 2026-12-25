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
use function is_array;
use function is_int;
use function is_string;
use function time;

final class RequestCodeTask extends AsyncTask{
	private const ON_COMPLETION = "completion";

	/** @param \Closure(LoginCode|string) : void $onCompletion */
	public function __construct(
		private string $clientId,
		\Closure $onCompletion
	){
		$this->storeLocal(self::ON_COMPLETION, $onCompletion);
	}

	public function onRun() : void{
		try{
			$application = LoginApplication::fromClientId($this->clientId);
			$this->setResult(XboxApi::postForm($application->codeUrl, ["client_id" => $application->clientId, "scope" => $application->scope, "response_type" => "device_code"]));
		}catch(\RuntimeException $e){
			$this->setResult(["error" => $e->getMessage()]);
		}
	}

	public function onCompletion() : void{
		/** @var \Closure(LoginCode|string) : void $onCompletion */
		$onCompletion = $this->fetchLocal(self::ON_COMPLETION);
		$onCompletion(self::parse($this->getResult()));
	}

	private static function parse(mixed $result) : LoginCode|string{
		$result = is_array($result) ? $result : [];
		$deviceCode = $result["device_code"] ?? null;
		$userCode = $result["user_code"] ?? null;
		$url = $result["verification_uri"] ?? null;
		$expiresIn = $result["expires_in"] ?? null;
		$interval = $result["interval"] ?? 5;
		if(!is_string($deviceCode) || !is_string($userCode) || !is_string($url) || !is_int($expiresIn) || !is_int($interval)){
			$error = $result["error_description"] ?? $result["error"] ?? null;
			return is_string($error) ? $error : "Unexpected answer";
		}
		return new LoginCode($deviceCode, $userCode, $url, $interval, time() + $expiresIn, time() + $interval);
	}
}
