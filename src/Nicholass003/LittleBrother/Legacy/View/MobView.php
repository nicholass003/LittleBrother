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

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\EntityMovement;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\MetadataProperty;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\AddEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\EntityEventPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\RemoveEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use pocketmine\entity\Human;
use pocketmine\entity\Living;
use pocketmine\math\AxisAlignedBB;
use pocketmine\player\Player;
use pocketmine\world\World;
use function ceil;
use function count;
use function floor;

final class MobView implements View{
	private const TYPES = [
		"minecraft:chicken" => 10,
		"minecraft:cow" => 11,
		"minecraft:pig" => 12,
		"minecraft:sheep" => 13,
		"minecraft:wolf" => 14,
		"minecraft:villager" => 15,
		"minecraft:mooshroom" => 16,
		"minecraft:squid" => 17,
		"minecraft:zombie" => 32,
		"minecraft:creeper" => 33,
		"minecraft:skeleton" => 34,
		"minecraft:spider" => 35,
		"minecraft:zombie_pigman" => 36,
		"minecraft:slime" => 37,
		"minecraft:enderman" => 38,
		"minecraft:silverfish" => 39,
		"minecraft:cave_spider" => 40,
		"minecraft:ghast" => 41,
		"minecraft:magma_cube" => 42,
		"minecraft:blaze" => 43
	];

	private const LIMIT = 48;
	private const VERTICAL_RANGE = 64.0;
	private const MOVE_THRESHOLD = 0.0004;
	private const METADATA_FLAGS = 0;
	private const METADATA_AIR = 1;
	private const FULL_AIR = 300;

	/** @return Packet[] what changed since the last call */
	public function update(Connection $connection, Player $self) : array{
		$position = $self->getPosition();
		$range = ChunkView::RADIUS * 16;
		$near = $position->getWorld()->getNearbyEntities(new AxisAlignedBB(
			$position->x - $range, $position->y - self::VERTICAL_RANGE, $position->z - $range,
			$position->x + $range, $position->y + self::VERTICAL_RANGE, $position->z + $range
		));

		$packets = [];
		$movements = [];
		$present = [];
		foreach($near as $entity){
			if(!($entity instanceof Living) || $entity instanceof Human || $entity->isClosed() || $entity->isFlaggedForDespawn()){
				continue;
			}
			$type = self::TYPES[$entity::getNetworkTypeId()] ?? null;
			$location = $entity->getLocation();
			if($type === null || !isset($connection->sentChunks[World::chunkHash((int) floor($location->x) >> 4, (int) floor($location->z) >> 4)])){
				continue;
			}
			$id = $entity->getId();
			$state = $connection->mobs[$id] ?? null;
			if($state === null && count($connection->mobs) + count($present) >= self::LIMIT){
				continue;
			}
			$present[$id] = true;
			$health = (int) ceil($entity->getHealth());
			$alive = $entity->isAlive();
			$pose = [$location->x, $location->y, $location->z, $location->yaw, $location->pitch];
			if($state === null){
				$add = new AddEntityPacket();
				$add->eid = $id;
				$add->type = $type;
				$add->x = $location->x;
				$add->y = $location->y;
				$add->z = $location->z;
				$motion = $entity->getMotion();
				$add->speedX = $motion->x;
				$add->speedY = $motion->y;
				$add->speedZ = $motion->z;
				$add->yaw = $location->yaw;
				$add->pitch = $location->pitch;
				$add->metadata = new EntityMetadata([
					new MetadataProperty(self::METADATA_FLAGS, MetadataProperty::TYPE_BYTE, 0),
					new MetadataProperty(self::METADATA_AIR, MetadataProperty::TYPE_SHORT, self::FULL_AIR)
				]);
				$packets[] = $add;
				$state = ["pose" => $pose, "health" => $health, "dead" => false];
			}else{
				if(($pose[0] - $state["pose"][0]) ** 2 + ($pose[1] - $state["pose"][1]) ** 2 + ($pose[2] - $state["pose"][2]) ** 2 > self::MOVE_THRESHOLD || $pose[3] !== $state["pose"][3] || $pose[4] !== $state["pose"][4]){
					$eye = $entity->getSize()->getHeight() / 2 + 0.1; //what 0.14 adds to the height of a creature
					$movements[] = new EntityMovement($id, $location->x, $location->y + $eye, $location->z, $location->yaw, $location->yaw, $location->pitch);
					$state["pose"] = $pose;
				}
				if(!$alive && !$state["dead"]){
					$state["dead"] = true;
					$packets[] = self::event($id, EntityEventPacket::DEATH_ANIMATION);
				}elseif($alive && $health < $state["health"]){
					$packets[] = self::event($id, EntityEventPacket::HURT_ANIMATION);
				}
				$state["health"] = $health;
			}
			$connection->mobs[$id] = $state;
		}

		foreach($connection->mobs as $id => $_){
			if(!isset($present[$id])){
				unset($connection->mobs[$id]);
				$remove = new RemoveEntityPacket();
				$remove->eid = $id;
				$packets[] = $remove;
			}
		}
		if($movements !== []){
			$move = new MoveEntityPacket();
			$move->entities = $movements;
			$packets[] = $move;
		}
		return $packets;
	}

	private static function event(int $id, int $event) : EntityEventPacket{
		$packet = new EntityEventPacket();
		$packet->eid = $id;
		$packet->event = $event;
		return $packet;
	}
}