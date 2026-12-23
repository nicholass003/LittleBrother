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

use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\nbt\tag\Tag;
use pocketmine\network\mcpe\convert\BlockStateDictionary;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\utils\Filesystem;
use pocketmine\VersionInfo;
use pocketmine\world\format\io\GlobalBlockStateHandlers;
use function array_fill;
use function array_filter;
use function array_intersect_key;
use function array_replace;
use function count;
use function hash;
use function in_array;
use const ARRAY_FILTER_USE_BOTH;

final class RuntimeBlockMapper{

	/** Increase when buildTables() gives a different result, so cached tables are rebuilt. */
	private const TABLE_VERSION = 2;

	/**
	 * Maps server runtime ID → client runtime ID.
	 * null = no mapping found (distinct from ID 0 which is a valid air block ID).
	 *
	 * @var array<int, array<int, int|null>>
	 */
	private array $serverToClientTables = [];

	/**
	 * Maps client runtime ID → server runtime ID.
	 * null = no mapping found.
	 *
	 * @var array<int, array<int, int|null>>
	 */
	private array $clientToServerTables = [];

	/** @var array<int, int> */
	private array $serverFallbackIds = [];

	/** @var array<int, int> */
	private array $clientFallbackIds = [];

	public function __construct(BedrockDataManager $manager, BlockTableCache $cache){
		[$serverStates, $serverMeta] = $this->readBlockData($manager, ProtocolInfo::CURRENT_PROTOCOL);
		$serverKey = VersionInfo::VERSION()->getFullVersion(true) . $this->hashBlockData($serverStates, $serverMeta);
		$serverDict = null;

		foreach(ProtocolVersion::SUPPORTED_PROTOCOLS as $protocol){
			if($protocol === ProtocolInfo::CURRENT_PROTOCOL || in_array($protocol, ProtocolVersion::LEGACY_PROTOCOLS, true)){
				continue;
			}

			$effectiveProtocol = ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;

			if(isset($this->serverToClientTables[$effectiveProtocol])){
				continue;
			}

			[$clientStates, $clientMeta] = $this->readBlockData($manager, $effectiveProtocol);
			$key = self::TABLE_VERSION . $serverKey . $this->hashBlockData($clientStates, $clientMeta);

			$tables = $cache->load($effectiveProtocol, $key);
			if($tables !== null){
				[$serverToClient, $clientToServer] = $tables;
				$this->serverToClientTables[$effectiveProtocol] = $serverToClient;
				$this->clientToServerTables[$effectiveProtocol] = $clientToServer;
				$this->buildFallbacks($effectiveProtocol, $serverToClient, $clientToServer);
				continue;
			}

			$serverDict ??= BlockStateDictionary::loadFromString($serverStates, $serverMeta);
			$this->buildTables($effectiveProtocol, $serverDict, BlockStateDictionary::loadFromString($clientStates, $clientMeta), BlockStateDictionary::loadPaletteFromString($clientStates));

			try{
				$cache->save($effectiveProtocol, $key, $this->serverToClientTables[$effectiveProtocol], $this->clientToServerTables[$effectiveProtocol]);
			}catch(\RuntimeException $e){
				//the tables are still usable, they are only built again on the next start
				\GlobalLogger::get()->warning("[LittleBrother] Could not cache the block tables of protocol $effectiveProtocol: " . $e->getMessage());
			}
		}
	}

	/**
	 * @return array{string, string}
	 */
	private function readBlockData(BedrockDataManager $manager, int $protocol) : array{
		$data = $manager->get($protocol);
		return [
			Filesystem::fileGetContents($data->canonicalBlockStates()),
			Filesystem::fileGetContents($data->blockStateMetaMap())
		];
	}

	private function hashBlockData(string $states, string $meta) : string{
		return hash("xxh128", $states) . hash("xxh128", $meta);
	}

	/**
	 * @param list<BlockStateData> $clientPalette states of $client with their original version, needed to upgrade them
	 */
	private function buildTables(int $protocol, BlockStateDictionary $server, BlockStateDictionary $client, array $clientPalette) : void{
		$serverStates = $server->getStates();
		$serverCount = count($serverStates);
		$clientCount = count($clientPalette);

		// null = unmapped. This is critical: 0 is a valid runtime ID (air),
		// so using 0 as "not found" silently corrupts air block translation.
		$serverToClient = array_fill(0, $serverCount, null);
		$clientToServer = array_fill(0, $clientCount, null);

		$upgrader = GlobalBlockStateHandlers::getUpgrader()->getBlockStateUpgrader();
		$upgradedClientIds = [];
		foreach($clientPalette as $i => $state){
			$serverId = $server->lookupStateIdFromData($upgrader->upgrade($state)) ?? $server->lookupStateIdFromData($state);
			if($serverId !== null){
				$clientToServer[$i] = $serverId;
				$upgradedClientIds[$serverId] ??= $i;
			}
		}

		for($i = 0; $i < $serverCount; $i++){
			$state = $server->generateDataFromStateId($i);
			if($state === null) continue;
			$clientId = $client->lookupStateIdFromData($state);
			if($clientId === null || $clientToServer[$clientId] !== $i){
				$clientId = $upgradedClientIds[$i] ?? $clientId;
			}
			if($clientId !== null){
				$serverToClient[$i] = $clientId;
			}
		}

		$serverToClient = $this->fillFromBaseStates($server, $serverToClient);

		$this->serverToClientTables[$protocol] = $serverToClient;
		$this->clientToServerTables[$protocol] = $clientToServer;

		$this->buildFallbacks($protocol, $serverToClient, $clientToServer);

		$mapped = count(array_filter($serverToClient, fn($v) => $v !== null));
		Debugger::log("RuntimeBlockMapper: protocol=$protocol serverMapped=$mapped/$serverCount");
	}

	/**
	 * A property that has only one value in all mapped states of a block does not exist on the client (e.g. the corner
	 * of stairs). The other states of that block use the client state of the one with that value.
	 *
	 * @param array<int, int|null> $serverToClient
	 *
	 * @return array<int, int|null>
	 */
	private function fillFromBaseStates(BlockStateDictionary $server, array $serverToClient) : array{
		$mapped = [];
		$unmapped = [];
		foreach($server->getStates() as $id => $entry){
			if($serverToClient[$id] !== null){
				$mapped[$entry->getStateName()][] = $id;
			}else{
				$unmapped[$entry->getStateName()][] = $id;
			}
		}

		foreach(array_intersect_key($unmapped, $mapped) as $name => $ids){
			$fixed = null;
			foreach($mapped[$name] as $id){
				$states = $server->generateDataFromStateId($id)?->getStates() ?? [];
				$fixed ??= $states;
				$fixed = array_filter($fixed, fn(Tag $tag, string $property) => isset($states[$property]) && $tag->equals($states[$property]), ARRAY_FILTER_USE_BOTH);
			}
			foreach($ids as $id){
				$states = $server->generateDataFromStateId($id)?->getStates() ?? [];
				$baseId = $server->lookupStateIdFromData(BlockStateData::current($name, array_replace($states, $fixed ?? [])));
				if($baseId !== null){
					$serverToClient[$id] = $serverToClient[$baseId];
				}
			}
		}

		return $serverToClient;
	}

	private function buildFallbacks(int $protocol, array $serverToClient, array $clientToServer) : void{
		// Fallback: use the first successfully mapped ID rather than hardcoded 0,
		// so unknown blocks become some valid client block instead of possibly air.
		$this->serverFallbackIds[$protocol] = 0;
		foreach($serverToClient as $clientId){
			if($clientId !== null){
				$this->serverFallbackIds[$protocol] = $clientId;
				break;
			}
		}

		$this->clientFallbackIds[$protocol] = 0;
		foreach($clientToServer as $serverId){
			if($serverId !== null){
				$this->clientFallbackIds[$protocol] = $serverId;
				break;
			}
		}
	}

	/**
	 * Normalizes a protocol version to its effective mapping protocol (parent if defined).
	 */
	private function normalizeProtocol(int $protocol) : int{
		return ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;
	}

	public function hasServerToClient(int $protocol, int $runtimeId) : bool{
		$table = $this->serverToClientTables[$this->normalizeProtocol($protocol)] ?? null;
		return $table === null || ($table[$runtimeId] ?? null) !== null;
	}

	public function serverToClient(int $protocol, int $runtimeId) : int{
		$effectiveProtocol = $this->normalizeProtocol($protocol);
		$table = $this->serverToClientTables[$effectiveProtocol] ?? null;

		if($table === null){
			return $runtimeId;
		}

		$mapped = $table[$runtimeId] ?? null;

		if($mapped !== null){
			return $mapped;
		}

		$fallback = $this->serverFallbackIds[$effectiveProtocol] ?? 0;
		Debugger::log("RuntimeBlockMapper: serverToClient id=$runtimeId not found for protocol=$protocol (effective=$effectiveProtocol), fallback=$fallback");
		return $fallback;
	}

	public function clientToServer(int $protocol, int $runtimeId) : int{
		$effectiveProtocol = $this->normalizeProtocol($protocol);
		$table = $this->clientToServerTables[$effectiveProtocol] ?? null;

		if($table === null){
			return $runtimeId;
		}

		$mapped = $table[$runtimeId] ?? null;

		if($mapped !== null){
			return $mapped;
		}

		$fallback = $this->clientFallbackIds[$effectiveProtocol] ?? 0;
		Debugger::log("RuntimeBlockMapper: clientToServer id=$runtimeId not found for protocol=$protocol (effective=$effectiveProtocol), fallback=$fallback");
		return $fallback;
	}

	public function getMappingStats(int $protocol) : array{
		$effectiveProtocol = $this->normalizeProtocol($protocol);
		$serverTable = $this->serverToClientTables[$effectiveProtocol] ?? [];
		$clientTable = $this->clientToServerTables[$effectiveProtocol] ?? [];
		return [
			'server_total' => count($serverTable),
			'server_mapped' => count(array_filter($serverTable, fn($v) => $v !== null)),
			'client_total' => count($clientTable),
			'client_mapped' => count(array_filter($clientTable, fn($v) => $v !== null)),
		];
	}
}
