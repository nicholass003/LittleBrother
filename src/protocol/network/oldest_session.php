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

use raklib\protocol\ConnectedPacket;
use raklib\RakLib;
use raklib\server\ServerSession;

final class OldestVersionSession extends ServerSession{
	private const SYSTEM_ADDRESS_COUNT = 10;

	protected function queueConnectedPacket(ConnectedPacket $packet, int $reliability, int $orderChannel, bool $immediate = false) : void{
		$count = RakLib::$SYSTEM_ADDRESS_COUNT;
		RakLib::$SYSTEM_ADDRESS_COUNT = self::SYSTEM_ADDRESS_COUNT;
		try{
			parent::queueConnectedPacket($packet, $reliability, $orderChannel, $immediate);
		}finally{
			RakLib::$SYSTEM_ADDRESS_COUNT = $count;
		}
	}
}
