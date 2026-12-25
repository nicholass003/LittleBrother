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
namespace Nicholass003\LittleBrother\Protocol\Network;

use raklib\protocol\MessageIdentifiers;
use raklib\server\ProtocolAcceptor;
use raklib\server\UnconnectedMessageHandler;
use raklib\utils\InternetAddress;
use function ord;
use function strlen;

final class MultiVersionMessageHandler extends UnconnectedMessageHandler{
	private const VERSION_OFFSET = 17;

	public function __construct(
		private MultiVersionServer $server,
		ProtocolAcceptor $protocolAcceptor
	){
		parent::__construct($server, $protocolAcceptor);
	}

	public function handleRaw(string $payload, InternetAddress $address) : bool{
		if(!parent::handleRaw($payload, $address)){
			return false;
		}
		if(ord($payload[0]) === MessageIdentifiers::ID_OPEN_CONNECTION_REQUEST_1 && strlen($payload) > self::VERSION_OFFSET){
			$this->server->setVersion($address, ord($payload[self::VERSION_OFFSET]));
		}
		return true;
	}
}
