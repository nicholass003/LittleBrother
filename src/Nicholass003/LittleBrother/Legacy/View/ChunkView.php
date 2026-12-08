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

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\BatchPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\FullChunkDataPacket;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\ChangeWatcher;
use Nicholass003\LittleBrother\Legacy\World\TerrainSerializer;
use pocketmine\player\Player;
use pocketmine\world\format\Chunk;
use pocketmine\world\World;
use function abs;
use function microtime;
use function usort;

final class ChunkView implements View{
	public const RADIUS = 4;
	public const TIME_PER_TICK = 0.02;

	/** @var array{int, int}[] chunk offsets, nearest first */
	private array $offsets = [];

	public function __construct(private TerrainSerializer $serializer){
		for($x = -self::RADIUS; $x <= self::RADIUS; ++$x){
			for($z = -self::RADIUS; $z <= self::RADIUS; ++$z){
				$this->offsets[] = [$x, $z];
			}
		}
		usort($this->offsets, fn(array $a, array $b) => ($a[0] ** 2 + $a[1] ** 2) <=> ($b[0] ** 2 + $b[1] ** 2));
	}

	public function packet(Connection $connection, World $world, int $x, int $z, ?Chunk $chunk) : BatchPacket{
		$packet = new FullChunkDataPacket();
		$packet->chunkX = $x;
		$packet->chunkZ = $z;
		$packet->order = 0; //columns
		//chunks the world has not generated stay empty
		$packet->data = $this->serializer->serialize($chunk);
		if($chunk !== null && $chunk->isPopulated()){
			$connection->sentChunks[World::chunkHash($x, $z)] = true;
			($connection->watcher ??= new ChangeWatcher())->watch($world, $x, $z);
		}
		$batch = new BatchPacket();
		$batch->packets = [$packet];
		return $batch;
	}

	/** @return BatchPacket[] */
	public function update(Connection $connection, Player $player) : array{
		$position = $player->getPosition();
		$world = $position->getWorld();
		$centerX = $position->getFloorX() >> 4;
		$centerZ = $position->getFloorZ() >> 4;

		if($connection->worldId !== $world->getId()){
			$connection->worldId = $world->getId();
			$connection->sentChunks = [];
			$connection->watcher?->release();
			$connection->drops = [];
			$connection->mobs = [];
		}
		//chunks left behind are forgotten, so they are sent again on return
		foreach($connection->sentChunks as $hash => $_){
			World::getXZ($hash, $x, $z);
			if(abs($x - $centerX) > self::RADIUS + 1 || abs($z - $centerZ) > self::RADIUS + 1){
				unset($connection->sentChunks[$hash]);
				$connection->watcher?->unwatch($x, $z);
			}
		}

		$packets = [];
		$deadline = microtime(true) + self::TIME_PER_TICK;
		foreach($this->offsets as [$offsetX, $offsetZ]){
			$x = $centerX + $offsetX;
			$z = $centerZ + $offsetZ;
			if(isset($connection->sentChunks[World::chunkHash($x, $z)])){
				continue;
			}
			$chunk = $world->getChunk($x, $z);
			if($chunk === null || !$chunk->isPopulated()){
				continue;
			}
			$packets[] = $this->packet($connection, $world, $x, $z, $chunk);
			if(microtime(true) >= $deadline){
				break;
			}
		}
		return $packets;
	}
}