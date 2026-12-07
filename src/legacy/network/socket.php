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

namespace Nicholass003\LittleBrother\Legacy\Network;

use raklib\server\ServerSocket;
use raklib\utils\InternetAddress;
use function ord;
use function str_repeat;
use function strlen;

final class LegacyServerSocket extends ServerSocket{
	private const ID_UNCONNECTED_PING = 0x01;
	private const ID_UNCONNECTED_PING_OPEN_CONNECTIONS = 0x02;
	private const PING_LENGTH_WITHOUT_GUID = 25;

	public function __construct(InternetAddress $bindAddress){
		parent::__construct($bindAddress);
	}

	public function readPacket(?string &$source, ?int &$port) : ?string{
		$buffer = parent::readPacket($source, $port);
		if($buffer === null || strlen($buffer) !== self::PING_LENGTH_WITHOUT_GUID){
			return $buffer;
		}
		$id = ord($buffer[0]);
		return $id === self::ID_UNCONNECTED_PING || $id === self::ID_UNCONNECTED_PING_OPEN_CONNECTIONS ? $buffer . str_repeat("\x00", 8) : $buffer;
	}
}
