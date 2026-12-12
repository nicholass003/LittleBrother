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

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\BatchPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\CraftingDataPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\PlayStatusPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\RespawnPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\SetDifficultyPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\SetHealthPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\SetSpawnPositionPacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\SetTimePacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Legacy\StartGamePacket;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\RecipeBook;
use Nicholass003\LittleBrother\Legacy\World\TerrainSerializer;
use pocketmine\player\Player;
use function array_fill;
use function floor;
use function max;
use function min;

final class JoinSequence{
	private const AUTO_JUMP = 0x40;
	private const TIME = 4800;
	private const EYE_HEIGHT = 1.62;
	private const MOVE_RESET = 1;

	public function __construct(private ChunkView $chunks, private InventoryView $inventory, private RecipeBook $recipes){}

	/** @return \Generator<int, Packet> */
	public function packets(Connection $connection, Player $player) : \Generator{
		$location = $player->getLocation();
		$world = $location->getWorld();
		//outside of 0 to 127 there is no place in a 0.14 world
		$x = $location->x;
		$y = max(0.0, min(TerrainSerializer::HEIGHT - 2.0, $location->y));
		$z = $location->z;
		$blockX = (int) floor($x);
		$blockY = (int) floor($y);
		$blockZ = (int) floor($z);

		$start = new StartGamePacket();
		$start->seed = -1;
		$start->dimension = 0;
		$start->generator = 1; //infinite
		$start->gamemode = $player->isCreative(true) ? 1 : 0;
		$start->eid = 0; //the receiving player is always entity 0
		$start->spawnX = $blockX;
		$start->spawnY = $blockY;
		$start->spawnZ = $blockZ;
		$start->x = $x;
		$start->y = $y;
		$start->z = $z;

		$spawn = new SetSpawnPositionPacket();
		$spawn->x = $blockX;
		$spawn->y = $blockY;
		$spawn->z = $blockZ;

		$health = new SetHealthPacket();
		$health->health = 20;

		$difficulty = new SetDifficultyPacket();
		$difficulty->difficulty = 1;

		foreach([$start, self::time(), $spawn, $health, $difficulty, self::container(ContainerSetContentPacket::WINDOW_CREATIVE, 0), $this->recipes()] as $packet){
			yield $packet;
		}

		$connection->worldId = $world->getId();
		$radius = ChunkView::RADIUS;
		for($chunkX = ($blockX >> 4) - $radius; $chunkX <= ($blockX >> 4) + $radius; ++$chunkX){
			for($chunkZ = ($blockZ >> 4) - $radius; $chunkZ <= ($blockZ >> 4) + $radius; ++$chunkZ){
				yield $this->chunks->packet($connection, $world, $chunkX, $chunkZ, $world->loadChunk($chunkX, $chunkZ));
			}
		}

		$settings = new AdventureSettingsPacket();
		$settings->flags = self::AUTO_JUMP;

		$respawn = new RespawnPacket();
		$respawn->x = $x;
		$respawn->y = $y;
		$respawn->z = $z;

		$spawned = new PlayStatusPacket();
		$spawned->status = PlayStatusPacket::PLAYER_SPAWN;

		$position = new MovePlayerPacket();
		$position->eid = 0;
		$position->x = $x;
		$position->y = $y + self::EYE_HEIGHT;
		$position->z = $z;
		$position->yaw = $location->yaw;
		$position->bodyYaw = $location->yaw;
		$position->pitch = $location->pitch;
		$position->mode = self::MOVE_RESET;
		$position->onGround = false;

		foreach([$settings, ...$this->inventory->contents($connection, $player), self::time(), $respawn, $spawned, $position] as $packet){
			yield $packet;
		}
	}

	//compressed, there are hundreds of recipes
	private function recipes() : BatchPacket{
		$crafting = new CraftingDataPacket();
		$crafting->entries = $this->recipes->entries();
		$crafting->cleanRecipes = true;
		$batch = new BatchPacket();
		$batch->packets = [$crafting];
		return $batch;
	}

	private static function time() : SetTimePacket{
		$time = new SetTimePacket();
		$time->time = self::TIME;
		$time->started = false;
		return $time;
	}

	private static function container(int $window, int $emptySlots) : ContainerSetContentPacket{
		$content = new ContainerSetContentPacket();
		$content->windowid = $window;
		$content->slots = $emptySlots > 0 ? array_fill(0, $emptySlots, new ItemStack(0, 0, 0, "")) : [];
		return $content;
	}
}