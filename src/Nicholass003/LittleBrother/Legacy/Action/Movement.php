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

namespace Nicholass003\LittleBrother\Legacy\Action;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\PlayerActionPacket;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\TerrainSerializer;
use pocketmine\entity\animation\ArmSwingAnimation;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use function fmod;
use function is_finite;
use function max;
use function min;

final class Movement{
	private const EYE_HEIGHT = 1.62;
	private const MOVE_RESET = 1;
	private const ARRIVAL_DISTANCE_SQUARED = 1.0;
	private const RESEND_AFTER = 20;

	private const ACTION_JUMP = 8;
	private const ACTION_START_SPRINT = 9;
	private const ACTION_STOP_SPRINT = 10;
	private const ACTION_START_SNEAK = 11;
	private const ACTION_STOP_SNEAK = 12;

	/** @return MovePlayerPacket|null a packet the client has to receive */
	public function move(Connection $connection, Player $player, MovePlayerPacket $packet) : ?MovePlayerPacket{
		foreach([$packet->x, $packet->y, $packet->z, $packet->yaw, $packet->pitch] as $value){
			if(!is_finite($value)){
				return null;
			}
		}
		$current = $player->getLocation();
		//a 0.14 client cannot be where its player is above or below its world, so it may not move it
		if($current->y < 0 || $current->y >= TerrainSerializer::HEIGHT){
			return null;
		}
		$position = (new Vector3($packet->x, $packet->y - self::EYE_HEIGHT, $packet->z))->round(4);

		if($connection->forcedPosition !== null){
			if($position->distanceSquared($connection->forcedPosition) > self::ARRIVAL_DISTANCE_SQUARED){
				if(++$connection->outdatedMoves < self::RESEND_AFTER){
					return null;
				}
				return $this->force($connection, $current->add(0, self::EYE_HEIGHT, 0), $current->yaw, $current->pitch);
			}
			$connection->forcedPosition = null;
		}

		$yaw = fmod($packet->yaw, 360.0);
		$player->setRotation($yaw < 0 ? $yaw + 360.0 : $yaw, max(-90.0, min(90.0, $packet->pitch)));
		if($connection->lastPosition === null || !$connection->lastPosition->equals($position)){
			$connection->lastPosition = $position;
			$player->handleMovement($position);
		}
		return null;
	}

	public function force(Connection $connection, Vector3 $eyes, float $yaw, float $pitch) : MovePlayerPacket{
		$feet = $eyes->subtract(0, self::EYE_HEIGHT, 0);
		$y = max(0.0, min(TerrainSerializer::HEIGHT - 2.0, $feet->y));
		$connection->forcedPosition = new Vector3($feet->x, $y, $feet->z);
		$connection->lastPosition = null;
		$connection->outdatedMoves = 0;

		$packet = new MovePlayerPacket();
		$packet->eid = 0;
		$packet->x = $feet->x;
		$packet->y = $y + self::EYE_HEIGHT;
		$packet->z = $feet->z;
		$packet->yaw = $yaw;
		$packet->bodyYaw = $yaw;
		$packet->pitch = $pitch;
		$packet->mode = self::MOVE_RESET;
		$packet->onGround = false;
		return $packet;
	}

	public function action(Player $player, PlayerActionPacket $packet) : void{
		match($packet->action){
			self::ACTION_JUMP => $player->jump(),
			self::ACTION_START_SPRINT => $player->toggleSprint(true),
			self::ACTION_STOP_SPRINT => $player->toggleSprint(false),
			self::ACTION_START_SNEAK => $player->toggleSneak(true),
			self::ACTION_STOP_SNEAK => $player->toggleSneak(false),
			default => null
		};
	}

	public function swing(Connection $connection, Player $player) : void{
		if(!$connection->swung){
			$connection->swung = true;
			$player->broadcastAnimation(new ArmSwingAnimation($player));
		}
	}
}