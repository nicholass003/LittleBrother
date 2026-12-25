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

namespace Nicholass003\LittleBrother\Protocol\Translator;

use function hash;
use function ord;
use function strlen;
use function substr;

final class ZlibHeader{
	private const HEADER = "\x78\x9c";
	private const HEADER_LENGTH = 2;
	private const CHECKSUM_LENGTH = 4;

	private function __construct(){}

	public static function isPresent(string $payload) : bool{
		return strlen($payload) > self::HEADER_LENGTH + self::CHECKSUM_LENGTH
			&& $payload[0] === self::HEADER[0]
			&& ((ord($payload[0]) << 8) | ord($payload[1])) % 31 === 0;
	}

	public static function remove(string $payload) : string{
		return substr($payload, self::HEADER_LENGTH, -self::CHECKSUM_LENGTH);
	}

	public static function add(string $deflated, string $data) : string{
		return self::HEADER . $deflated . hash("adler32", $data, true);
	}
}
