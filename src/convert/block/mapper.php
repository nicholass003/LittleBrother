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

use Nicholass003\LittleBrother\Convert\BedrockData;
use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use pocketmine\promise\Promise;
use pocketmine\promise\PromiseResolver;
use pocketmine\scheduler\AsyncPool;
use pocketmine\utils\Filesystem;
use pocketmine\VersionInfo;
use function array_filter;
use function array_key_first;
use function count;
use function in_array;
use function is_array;
use function json_decode;
use const JSON_THROW_ON_ERROR;

final class RuntimeBlockMapper{

	/** @var array<int, BlockTables> */
	private array $tables = [];

	/** @var array<int, PromiseResolver<null>> */
	private array $loading = [];

	/** @var array<int, list<array{int, int}>> */
	private array $legacyIds = [];

	private string $serverVersion;

	public function __construct(
		private BedrockDataManager $dataManager,
		private AsyncPool $asyncPool,
		private string $cachePath
	){
		$this->serverVersion = VersionInfo::VERSION()->getFullVersion(true);
	}

	/**
	 * @return Promise<null>
	 */
	public function load(int $protocol) : Promise{
		$protocol = $this->normalizeProtocol($protocol);
		if(isset($this->loading[$protocol])){
			return $this->loading[$protocol]->getPromise();
		}

		/** @var PromiseResolver<null> $resolver */
		$resolver = new PromiseResolver();
		if(isset($this->tables[$protocol]) || !$this->needsTables($protocol)){
			$resolver->resolve(null);
			return $resolver->getPromise();
		}

		$this->loading[$protocol] = $resolver;
		if(count($this->loading) === 1){
			$this->loadNext();
		}
		return $resolver->getPromise();
	}

	//one at a time, building takes seconds and the other workers have to verify logins and generate chunks
	private function loadNext() : void{
		$protocol = array_key_first($this->loading);
		if($protocol === null){
			return;
		}
		$this->asyncPool->submitTask(new LoadBlockTablesTask(
			$this->cachePath,
			$this->serverVersion,
			$this->dataManager->get(ProtocolInfo::CURRENT_PROTOCOL)->canonicalBlockStates(),
			$protocol,
			$this->dataManager->get($protocol)->canonicalBlockStates(),
			function(BlockTables|string $result) use ($protocol) : void{
				$resolver = $this->loading[$protocol];
				unset($this->loading[$protocol]);
				$this->loadNext();
				if($result instanceof BlockTables){
					$this->tables[$protocol] = $result;
					$resolver->resolve(null);
				}else{
					\GlobalLogger::get()->error("[LittleBrother] Could not load the block tables of protocol $protocol: $result");
					$resolver->reject();
				}
			}
		));
	}

	private function needsTables(int $protocol) : bool{
		return $protocol !== ProtocolInfo::CURRENT_PROTOCOL
			&& in_array($protocol, ProtocolVersion::SUPPORTED_PROTOCOLS, true)
			&& !in_array($protocol, ProtocolVersion::LEGACY_PROTOCOLS, true);
	}

	private function getTables(int $protocol) : ?BlockTables{
		$protocol = $this->normalizeProtocol($protocol);
		if(isset($this->tables[$protocol])){
			return $this->tables[$protocol];
		}
		if(!$this->needsTables($protocol)){
			return null;
		}
		//sessions wait for load(), only other callers get here
		return $this->tables[$protocol] = new BlockTables(...BlockTableLoader::load(
			$this->cachePath,
			$this->serverVersion,
			$this->dataManager->get(ProtocolInfo::CURRENT_PROTOCOL)->canonicalBlockStates(),
			$protocol,
			$this->dataManager->get($protocol)->canonicalBlockStates()
		));
	}

	private function normalizeProtocol(int $protocol) : int{
		return ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;
	}

	public function hasServerToClient(int $protocol, int $runtimeId) : bool{
		$tables = $this->getTables($protocol);
		return $tables === null || ($tables->serverToClient[$runtimeId] ?? null) !== null;
	}

	public function serverToClient(int $protocol, int $runtimeId) : int{
		$tables = $this->getTables($protocol);
		if($tables === null){
			return $runtimeId;
		}

		$mapped = $tables->serverToClient[$runtimeId] ?? null;
		if($mapped !== null){
			return $mapped;
		}

		if(Debugger::isLogEnabled()){
			Debugger::log("RuntimeBlockMapper: serverToClient id=$runtimeId not found for protocol=$protocol, fallback=$tables->serverFallbackId");
		}
		return $tables->serverFallbackId;
	}

	public function clientToServer(int $protocol, int $runtimeId) : int{
		$tables = $this->getTables($protocol);
		if($tables === null){
			return $runtimeId;
		}

		$mapped = $tables->clientToServer[$runtimeId] ?? null;
		if($mapped !== null){
			return $mapped;
		}

		if(Debugger::isLogEnabled()){
			Debugger::log("RuntimeBlockMapper: clientToServer id=$runtimeId not found for protocol=$protocol, fallback=$tables->clientFallbackId");
		}
		return $tables->clientFallbackId;
	}

	/** @return array{int, int} */
	public function serverToLegacy(int $protocol, int $runtimeId) : array{
		return $this->getLegacyIds($protocol)[$this->serverToClient($protocol, $runtimeId)] ?? [0, 0];
	}

	/** @return list<array{int, int}> */
	public function getLegacyIds(int $protocol) : array{
		$protocol = $this->normalizeProtocol($protocol);
		return $this->legacyIds[$protocol] ??= $this->loadLegacyIds($this->dataManager->get($protocol));
	}

	/** @return list<array{int, int}> */
	private function loadLegacyIds(BedrockData $data) : array{
		$ids = json_decode(Filesystem::fileGetContents($data->blockIdMap()), true, flags: JSON_THROW_ON_ERROR);
		$metas = json_decode(Filesystem::fileGetContents($data->blockStateMetaMap()), true, flags: JSON_THROW_ON_ERROR);
		if(!is_array($ids) || !is_array($metas)){
			throw new \RuntimeException("Invalid block ids of protocol $data->protocol");
		}
		$result = [];
		foreach((new NetworkNbtSerializer())->readMultiple(Filesystem::fileGetContents($data->canonicalBlockStates())) as $i => $root){
			$result[] = [$ids[$root->mustGetCompoundTag()->getString("name")] ?? 0, $metas[$i]];
		}
		return $result;
	}

	/**
	 * @return array{server_total: int, server_mapped: int, client_total: int, client_mapped: int}
	 */
	public function getMappingStats(int $protocol) : array{
		$tables = $this->getTables($protocol);
		$serverTable = $tables->serverToClient ?? [];
		$clientTable = $tables->clientToServer ?? [];
		return [
			'server_total' => count($serverTable),
			'server_mapped' => count(array_filter($serverTable, fn($v) => $v !== null)),
			'client_total' => count($clientTable),
			'client_mapped' => count(array_filter($clientTable, fn($v) => $v !== null)),
		];
	}
}
