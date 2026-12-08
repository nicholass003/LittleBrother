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

namespace Nicholass003\LittleBrother\Legacy\View;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy\EntityEventPacket;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy\RespawnPacket;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy\SetHealthPacket;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use pocketmine\player\Player;
use function ceil;
use function max;
use function microtime;

final class HealthView implements View{
	private const RESPAWN_WAIT = 6.0;

	/** @return Packet[] */
	public function update(Connection $connection, Player $player) : array{
		$health = max(0, (int) ceil($player->getHealth()));
		if($health === $connection->health){
			return [];
		}
		$previous = $connection->health;
		$connection->health = $health;

		$packets = [];
		$set = new SetHealthPacket();
		$set->health = $health;
		$packets[] = $set;
		if($previous > $health && $previous !== -1){
			$event = new EntityEventPacket();
			$event->eid = 0; //the receiving player is always entity 0
			$event->event = $health === 0 ? EntityEventPacket::DEATH_ANIMATION : EntityEventPacket::HURT_ANIMATION;
			$packets[] = $event;
		}
		return $packets;
	}

	/** @return Packet[] what the client needs to leave the death screen, empty while it still waits */
	public function respawn(Connection $connection, Player $player) : array{
		$connection->deadSince ??= microtime(true);
		if(!$connection->respawnRequested && microtime(true) - $connection->deadSince < self::RESPAWN_WAIT){
			return [];
		}
		$connection->deadSince = null;
		$connection->respawnRequested = false;
		$player->respawn();

		$position = $player->getPosition();
		$respawn = new RespawnPacket();
		$respawn->x = $position->x;
		$respawn->y = $position->y;
		$respawn->z = $position->z;
		return [$respawn];
	}
}