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

use pocketmine\utils\Internet;
use pocketmine\utils\InternetException;
use function http_build_query;
use function is_array;
use function is_file;
use function json_decode;
use function json_encode;
use const CURLOPT_CAINFO;
use const CURLOPT_FOLLOWLOCATION;
use const CURLOPT_POSTFIELDS;
use const CURLOPT_SSL_OPTIONS;
use const CURLOPT_SSL_VERIFYPEER;
use const CURLSSLOPT_NATIVE_CA;
use const JSON_THROW_ON_ERROR;
use const PHP_OS_FAMILY;

final class XboxApi{
	private const TIMEOUT = 8;
	private const CERTIFICATE_FILES = [
		"/etc/ssl/certs/ca-certificates.crt",
		"/etc/pki/tls/certs/ca-bundle.crt",
		"/etc/ssl/ca-bundle.pem",
		"/etc/ssl/cert.pem"
	];

	/**
	 * @param array<string, string> $fields
	 * @return mixed[]
	 */
	public static function postForm(string $url, array $fields) : array{
		return self::post($url, http_build_query($fields), ["Content-Type: application/x-www-form-urlencoded"]);
	}

	/**
	 * @param mixed[] $body
	 * @return mixed[]
	 */
	public static function postJson(string $url, array $body) : array{
		return self::post($url, json_encode($body, JSON_THROW_ON_ERROR), ["Content-Type: application/json", "Accept: application/json", "x-xbl-contract-version: 1"]);
	}

	/**
	 * @param list<string> $headers
	 * @return mixed[]
	 */
	private static function post(string $url, string $body, array $headers) : array{
		try{
			$result = Internet::simpleCurl($url, self::TIMEOUT, $headers, [CURLOPT_POSTFIELDS => $body, CURLOPT_FOLLOWLOCATION => false] + self::getTlsOptions());
		}catch(InternetException $e){
			throw new \RuntimeException($e->getMessage(), 0, $e);
		}
		$json = json_decode($result->getBody(), true);
		if(!is_array($json)){
			throw new \RuntimeException("Unexpected answer with status " . $result->getCode());
		}
		return $json;
	}

	/** @return array<int, mixed> */
	private static function getTlsOptions() : array{
		//PocketMine does not verify certificates, anyone between the server and Microsoft could then name the player
		$options = [CURLOPT_SSL_VERIFYPEER => true];
		if(PHP_OS_FAMILY === "Windows"){
			return $options + [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA];
		}
		foreach(self::CERTIFICATE_FILES as $file){
			if(is_file($file)){
				return $options + [CURLOPT_CAINFO => $file];
			}
		}
		return $options;
	}
}
