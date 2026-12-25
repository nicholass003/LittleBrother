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

namespace Nicholass003\LittleBrother\Convert\Block;

use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\BlockStateNames;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\network\mcpe\convert\BlockStateDictionary;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;
use pocketmine\utils\Filesystem;
use pocketmine\world\format\io\GlobalBlockStateHandlers;
use function array_fill;
use function array_filter;
use function array_intersect_key;
use function array_replace;
use function count;
use function hash;
use const ARRAY_FILTER_USE_BOTH;

//used in async workers, the plugin instance does not exist there
final class BlockTableLoader{

	//increase when build() gives a different result, so cached tables are rebuilt
	private const TABLE_VERSION = 5;

	private function __construct(){}

	/**
	 * @return array{array<int, int|null>, array<int, int|null>} server => client, client => server
	 */
	public static function load(string $cachePath, string $serverVersion, string $serverPalettePath, int $protocol, string $clientPalettePath) : array{
		$cache = new BlockTableCache($cachePath);
		$serverPalette = Filesystem::fileGetContents($serverPalettePath);
		$clientPalette = Filesystem::fileGetContents($clientPalettePath);
		$key = self::TABLE_VERSION . $serverVersion . hash("xxh128", $serverPalette) . hash("xxh128", $clientPalette);

		$tables = $cache->load($protocol, $key);
		if($tables === null){
			$tables = self::build(BlockStateDictionary::loadPaletteFromString($serverPalette), BlockStateDictionary::loadPaletteFromString($clientPalette));
			try{
				$cache->save($protocol, $key, $tables[0], $tables[1]);
			}catch(\RuntimeException $e){
				//the tables are still usable, they are only built again on the next start
				\GlobalLogger::get()->warning("[LittleBrother] Could not cache the block tables of protocol $protocol: " . $e->getMessage());
			}
		}
		return $tables;
	}

	/**
	 * @param list<BlockStateData> $palette
	 */
	private static function createDictionary(array $palette) : BlockStateDictionary{
		$entries = [];
		$known = [];
		foreach($palette as $id => $state){
			$key = $state->getName() . BlockStateDictionaryEntry::encodeStateProperties($state->getStates());
			if(!isset($known[$key])){ //older palettes have unused metas with the state of meta 0
				$known[$key] = true;
				$entries[$id] = new BlockStateDictionaryEntry($state->getName(), $state->getStates(), 0);
			}
		}
		return new BlockStateDictionary($entries);
	}

	/**
	 * @param list<BlockStateData> $serverPalette
	 * @param list<BlockStateData> $clientPalette
	 *
	 * @return array{array<int, int|null>, array<int, int|null>}
	 */
	private static function build(array $serverPalette, array $clientPalette) : array{
		$server = self::createDictionary($serverPalette);
		$client = self::createDictionary($clientPalette);

		//null = unmapped, 0 is a valid runtime ID
		$serverToClient = array_fill(0, count($serverPalette), null);
		$clientToServer = array_fill(0, count($clientPalette), null);

		$upgrader = GlobalBlockStateHandlers::getUpgrader()->getBlockStateUpgrader();
		$upgradedClientIds = [];
		foreach($clientPalette as $i => $state){
			$serverId = $server->lookupStateIdFromData($upgrader->upgrade($state)) ?? $server->lookupStateIdFromData($state);
			if($serverId !== null){
				$clientToServer[$i] = $serverId;
				$upgradedClientIds[$serverId] ??= $i;
			}
		}

		foreach($serverPalette as $i => $state){
			$clientId = $client->lookupStateIdFromData($state);
			if($clientId === null || $clientToServer[$clientId] !== $i){
				$clientId = $upgradedClientIds[$i] ?? $clientId;
			}
			if($clientId !== null){
				$serverToClient[$i] = $clientId;
			}
		}

		$serverToClient = self::fillFromBaseStates($server, $serverPalette, $serverToClient);
		return [self::joinDoorHalves($server, $serverPalette, $serverToClient), $clientToServer];
	}

	/**
	 * @param list<BlockStateData> $serverPalette
	 * @param array<int, int|null> $serverToClient
	 *
	 * @return array<int, int|null>
	 */
	private static function fillFromBaseStates(BlockStateDictionary $server, array $serverPalette, array $serverToClient) : array{
		$mapped = [];
		$unmapped = [];
		foreach($serverPalette as $id => $state){
			if($serverToClient[$id] !== null){
				$mapped[$state->getName()][] = $id;
			}else{
				$unmapped[$state->getName()][] = $id;
			}
		}

		foreach(array_intersect_key($unmapped, $mapped) as $name => $ids){
			//a property with one value in all mapped states does not exist on the client, e.g. the corner of stairs
			$fixed = null;
			foreach($mapped[$name] as $id){
				$states = $serverPalette[$id]->getStates();
				$fixed ??= $states;
				$fixed = array_filter($fixed, fn(Tag $tag, string $property) => isset($states[$property]) && $tag->equals($states[$property]), ARRAY_FILTER_USE_BOTH);
			}
			foreach($ids as $id){
				$baseId = $server->lookupStateIdFromData(BlockStateData::current($name, array_replace($serverPalette[$id]->getStates(), $fixed ?? [])));
				if($baseId !== null){
					$serverToClient[$id] = $serverToClient[$baseId];
				}
			}
		}

		return $serverToClient;
	}

	/**
	 * @param list<BlockStateData> $serverPalette
	 * @param array<int, int|null> $serverToClient
	 *
	 * @return array<int, int|null>
	 */
	private static function joinDoorHalves(BlockStateDictionary $server, array $serverPalette, array $serverToClient) : array{
		$joined = $serverToClient;
		foreach($serverPalette as $id => $state){
			$hinge = $state->getState(BlockStateNames::DOOR_HINGE_BIT);
			if($hinge === null){
				continue;
			}
			$otherHinge = new ByteTag(1 - (int) $hinge->getValue());
			$otherId = $server->lookupStateIdFromData(BlockStateData::current($state->getName(), [BlockStateNames::DOOR_HINGE_BIT => $otherHinge] + $state->getStates()));
			if($otherId === null || ($serverToClient[$id] === null) === ($serverToClient[$otherId] === null)){
				continue; //unknown door, or a client that has all states
			}
			if($state->getState(BlockStateNames::UPPER_BLOCK_BIT)?->getValue() !== 1){
				$joined[$id] = $serverToClient[$id] ?? $serverToClient[$otherId];
				continue;
			}
			//their upper half only has the hinge, in the same bit as the first one of the direction
			$upperId = $server->lookupStateIdFromData(BlockStateData::current($state->getName(), [
				BlockStateNames::MC_CARDINAL_DIRECTION => new StringTag($hinge->getValue() === 1 ? BlockStateStringValues::MC_CARDINAL_DIRECTION_WEST : BlockStateStringValues::MC_CARDINAL_DIRECTION_SOUTH),
				BlockStateNames::OPEN_BIT => new ByteTag(0)
			] + $state->getStates()));
			$joined[$id] = $upperId === null ? null : $serverToClient[$upperId];
		}
		return $joined;
	}
}
