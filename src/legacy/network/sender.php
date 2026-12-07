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

use pocketmine\network\mcpe\PacketSender;

final class LegacyPacketSender implements PacketSender{
	public function __construct(
		private LegacyNetworkInterface $interface,
		private int $sessionId
	){}

	public function send(string $payload, bool $immediate, ?int $receiptId) : void{
		$this->interface->forwardToClient($this->sessionId, $payload);
		if($receiptId !== null){
			$this->interface->queueReceipt($this->sessionId, $receiptId);
		}
	}

	public function close(string $reason = "unknown reason") : void{
		$this->interface->disconnect($this->sessionId, "Disconnected by the server");
	}
}
