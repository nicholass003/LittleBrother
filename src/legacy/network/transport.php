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

use Nicholass003\LittleBrother\Legacy\Session\LoginPolicy;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\EntityEventBroadcaster;
use pocketmine\network\mcpe\PacketBroadcaster;
use pocketmine\network\Transport;
use pocketmine\Server;
use raklib\utils\InternetAddress;

final class LegacyTransport implements Transport{
	public const NAME = "littlebrother-legacy";

	/** @param string[] $allowedNames */
	public function __construct(
		private Server $server,
		private InternetAddress $address,
		private array $allowedNames,
		private bool $commands
	){}

	public function createInterfaces(
		PacketBroadcaster $packetBroadcaster,
		EntityEventBroadcaster $entityEventBroadcaster,
		TypeConverter $typeConverter
	) : array{
		return [new LegacyNetworkInterface(
			$this->server,
			$this->address,
			new LoginPolicy($this->server, $this->allowedNames),
			$packetBroadcaster,
			$entityEventBroadcaster,
			$typeConverter,
			$this->commands
		)];
	}
}
