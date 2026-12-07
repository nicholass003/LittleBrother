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

namespace Nicholass003\LittleBrother\Legacy\World;

use pocketmine\math\Vector3;
use pocketmine\world\ChunkListener;
use pocketmine\world\ChunkListenerNoOpTrait;
use pocketmine\world\format\Chunk;
use pocketmine\world\World;
use function count;

final class ChangeWatcher implements ChunkListener{
	use ChunkListenerNoOpTrait;

	private const MAX_BLOCKS = 1024;
	private const HEIGHT = 128;

	private ?World $world = null;
	/** @var array<int, array{int, int}> chunk hash => [chunk X, chunk Z] */
	private array $watched = [];
	/** @var array<string, array{int, int, int}> */
	private array $blocks = [];
	/** @var array<int, true> chunk hashes the server replaced */
	private array $replaced = [];

	public function watch(World $world, int $chunkX, int $chunkZ) : void{
		if($this->world !== $world){
			$this->release();
			$this->world = $world;
		}
		$hash = World::chunkHash($chunkX, $chunkZ);
		if(!isset($this->watched[$hash])){
			$this->watched[$hash] = [$chunkX, $chunkZ];
			$world->registerChunkListener($this, $chunkX, $chunkZ);
		}
	}

	public function unwatch(int $chunkX, int $chunkZ) : void{
		$hash = World::chunkHash($chunkX, $chunkZ);
		if(isset($this->watched[$hash])){
			unset($this->watched[$hash]);
			$this->world?->unregisterChunkListener($this, $chunkX, $chunkZ);
		}
	}

	public function release() : void{
		$this->world?->unregisterChunkListenerFromAll($this);
		$this->world = null;
		$this->watched = [];
		$this->blocks = [];
		$this->replaced = [];
	}

	/** @return array{int, int, int}[] positions of the blocks that changed since the last call */
	public function takeBlocks() : array{
		$blocks = array_values($this->blocks);
		$this->blocks = [];
		return $blocks;
	}

	/** @return array<int, true> chunk hashes that changed so much that they should be sent again */
	public function takeReplaced() : array{
		$replaced = $this->replaced;
		$this->replaced = [];
		return $replaced;
	}

	public function onBlockChanged(Vector3 $block) : void{
		$y = $block->getFloorY();
		if($y < 0 || $y >= self::HEIGHT){
			return;
		}
		$x = $block->getFloorX();
		$z = $block->getFloorZ();
		if(count($this->blocks) >= self::MAX_BLOCKS){
			$this->replaced[World::chunkHash($x >> Chunk::COORD_BIT_SIZE, $z >> Chunk::COORD_BIT_SIZE)] = true;
			return;
		}
		$this->blocks[$x . ":" . $y . ":" . $z] = [$x, $y, $z];
	}
}
