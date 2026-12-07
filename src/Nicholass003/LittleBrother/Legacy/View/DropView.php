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

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\EntityMovement;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\AddItemEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\RemoveEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy\TakeItemEntityPacket;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use pocketmine\entity\object\ItemEntity;
use pocketmine\math\AxisAlignedBB;
use pocketmine\player\Player;
use pocketmine\world\World;
use function floor;

final class DropView implements View{
	private const ITEM_OFFSET = 0.225;
	private const MOVE_THRESHOLD = 0.0004;
	private const PICKUP_DISTANCE = 9.0;
	private const VERTICAL_RANGE = 128.0;

	public function __construct(private ItemMapper $items){}

	/** @return Packet[] what changed since the last call */
	public function update(Connection $connection, Player $self) : array{
		$position = $self->getPosition();
		$world = $position->getWorld();
		$range = ChunkView::RADIUS * 16;
		$near = $world->getNearbyEntities(new AxisAlignedBB(
			$position->x - $range, $position->y - self::VERTICAL_RANGE, $position->z - $range,
			$position->x + $range, $position->y + self::VERTICAL_RANGE, $position->z + $range
		));

		$packets = [];
		$movements = [];
		$present = [];
		foreach($near as $entity){
			if(!($entity instanceof ItemEntity) || $entity->isClosed() || $entity->isFlaggedForDespawn()){
				continue;
			}
			$location = $entity->getLocation();
			if(!isset($connection->sentChunks[World::chunkHash((int) floor($location->x) >> 4, (int) floor($location->z) >> 4)])){
				continue;
			}
			$id = $entity->getId();
			$item = $this->items->toLegacy($entity->getItem());
			if($item->id === 0){
				continue;
			}
			$state = $connection->drops[$id] ?? null;
			if($state !== null && $state["count"] !== $item->count){
				$packets[] = self::remove($id);
				$state = null;
			}
			if($state === null){
				$packet = new AddItemEntityPacket();
				$packet->eid = $id;
				$packet->item = $item;
				$packet->x = $location->x;
				$packet->y = $location->y;
				$packet->z = $location->z;
				$motion = $entity->getMotion();
				$packet->speedX = $motion->x;
				$packet->speedY = $motion->y;
				$packet->speedZ = $motion->z;
				$packets[] = $packet;
			}elseif(($state["position"][0] - $location->x) ** 2 + ($state["position"][1] - $location->y) ** 2 + ($state["position"][2] - $location->z) ** 2 > self::MOVE_THRESHOLD){
				$movements[] = new EntityMovement($id, $location->x, $location->y + self::ITEM_OFFSET, $location->z, 0.0, 0.0, 0.0);
			}else{
				$present[$id] = true;
				continue;
			}
			$present[$id] = true;
			$connection->drops[$id] = ["position" => [$location->x, $location->y, $location->z], "count" => $item->count];
		}

		foreach($connection->drops as $id => $state){
			if(isset($present[$id])){
				continue;
			}
			unset($connection->drops[$id]);
			$distance = ($state["position"][0] - $position->x) ** 2 + ($state["position"][1] - $position->y) ** 2 + ($state["position"][2] - $position->z) ** 2;
			if($distance <= self::PICKUP_DISTANCE){
				$take = new TakeItemEntityPacket();
				$take->target = $id;
				$take->eid = 0; //the receiving player is always entity 0
				$packets[] = $take;
			}
			$packets[] = self::remove($id);
		}
		if($movements !== []){
			$move = new MoveEntityPacket();
			$move->entities = $movements;
			$packets[] = $move;
		}
		return $packets;
	}

	private static function remove(int $id) : RemoveEntityPacket{
		$packet = new RemoveEntityPacket();
		$packet->eid = $id;
		return $packet;
	}
}