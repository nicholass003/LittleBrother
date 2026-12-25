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

namespace Nicholass003\LittleBrother\Auth;

use pocketmine\network\mcpe\auth\AuthJwtHelper;
use pocketmine\network\mcpe\auth\VerifyLoginException;
use pocketmine\network\mcpe\JwtUtils;
use pocketmine\scheduler\AsyncTask;
use function base64_decode;
use function is_array;
use function is_string;

final class TransitionLoginTask extends AsyncTask{
	private const ON_COMPLETION = "completion";

	/** @param \Closure(?string $error, ?string $clientPublicKey) : void $onCompletion */
	public function __construct(
		private string $certificate,
		private string $clientDataJwt,
		\Closure $onCompletion
	){
		$this->storeLocal(self::ON_COMPLETION, $onCompletion);
	}

	public function onRun() : void{
		try{
			//0.15 makes one certificate when the game starts, valid for a second, so its times are not checked
			AuthJwtHelper::validateSelfSignedToken($this->certificate, null);
			[, $claims] = JwtUtils::parse($this->certificate);
			$key = is_string($claims["identityPublicKey"] ?? null) ? base64_decode($claims["identityPublicKey"], true) : false;
			if($key === false){
				throw new VerifyLoginException("Invalid identityPublicKey");
			}
			AuthJwtHelper::validateSelfSignedToken($this->clientDataJwt, $key);
			$this->setResult([null, $key]);
		}catch(VerifyLoginException $e){
			$this->setResult([$e->getMessage(), null]);
		}
	}

	public function onCompletion() : void{
		/** @var \Closure(?string, ?string) : void $onCompletion */
		$onCompletion = $this->fetchLocal(self::ON_COMPLETION);
		$result = $this->getResult();
		$onCompletion(...(is_array($result) ? $result : ["Login could not be checked", null]));
	}
}
