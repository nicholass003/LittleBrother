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

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\UpdateBlockPacket;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\BlockMapper;
use Nicholass003\LittleBrother\Legacy\World\TerrainSerializer;
use pocketmine\player\Player;
use pocketmine\world\World;

final class BlockView implements View{
	private const FLAGS = 0b0011;

	public function __construct(private BlockMapper $blocks){}

	/** @return UpdateBlockPacket[] */
	public function update(Connection $connection, Player $player) : array{
		$watcher = $connection->watcher;
		if($watcher === null){
			return [];
		}
		foreach($watcher->takeReplaced() as $hash => $_){
			unset($connection->sentChunks[$hash]);
		}
		$world = $player->getWorld();
		$records = [];
		foreach($watcher->takeBlocks() as [$x, $y, $z]){
			//a chunk the client no longer has is sent whole when it returns
			if(isset($connection->sentChunks[World::chunkHash($x >> 4, $z >> 4)])){
				$records[] = $this->record($world, $x, $y, $z);
			}
		}
		return $records === [] ? [] : [self::packet($records)];
	}

	public function correct(Player $player, int $x, int $y, int $z) : ?UpdateBlockPacket{
		if($y < 0 || $y >= TerrainSerializer::HEIGHT){
			return null;
		}
		return self::packet([$this->record($player->getWorld(), $x, $y, $z)]);
	}

	/** @return array{int, int, int, int, int, int} x, z, y, block ID, metadata, flags */
	private function record(World $world, int $x, int $y, int $z) : array{
		$mapped = $this->blocks->map($world->getBlockAt($x, $y, $z)->getStateId());
		return [$x, $z, $y, $mapped >> 4, $mapped & 0x0f, self::FLAGS];
	}

	/** @param array<int, array{int, int, int, int, int, int}> $records */
	private static function packet(array $records) : UpdateBlockPacket{
		$packet = new UpdateBlockPacket();
		$packet->records = $records;
		return $packet;
	}
}