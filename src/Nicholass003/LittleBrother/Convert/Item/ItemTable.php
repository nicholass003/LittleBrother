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
namespace Nicholass003\LittleBrother\Convert\Item;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemTableEntry;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemTypeEntry;
use pocketmine\data\bedrock\item\upgrade\ItemIdMetaUpgrader;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry as ServerItemTypeEntry;
use function array_flip;
use function array_key_exists;
use function array_keys;
use function in_array;
use function max;
use function mb_strtolower;
use function str_starts_with;

final class ItemTable{

	public const FIRST_ITEM_ID = 256;

	private const VANILLA_PREFIX = "minecraft:";
	private const PLACEHOLDER = "minecraft:info_update";
	private const VERSION_NONE = 2;
	private const EMPTY_NBT = "\x0a\x00\x00";

	/** @var array<string, int> */
	private array $ids = [];

	/** @var array<int, array{int, int}|null> */
	private array $serverToClient = [];

	/** @var array<int, array<int, int>> */
	private array $clientToServer = [];

	/** @var array<string, int> */
	private array $serverIds = [];

	/** @var array<int, ServerItemTypeEntry> */
	private array $serverEntries = [];

	/** @var list<ServerItemTypeEntry> */
	private array $customEntries = [];

	/** @var array<int, int> */
	private array $fixedIds = [];

	/** @var array<int, int> */
	private array $idsByFixedId = [];

	/**
	 * @param array<string, bool>       $clientItems
	 * @param list<ServerItemTypeEntry> $serverEntries
	 * @param array<string, int>        $fixedClientIds
	 * @param array<string, list<int>>  $knownMetas
	 */
	public function __construct(
		private array $clientItems,
		array $serverEntries,
		ItemIdMetaUpgrader $upgrader,
		array $fixedClientIds,
		bool $hasCustomItems,
		private array $knownMetas = []
	){
		$nextId = 0;
		foreach($serverEntries as $entry){
			$this->serverIds[$entry->getStringId()] = $entry->getNumericId();
			$this->serverEntries[$entry->getNumericId()] = $entry;
			$nextId = max($nextId, $entry->getNumericId());
			if($hasCustomItems && !str_starts_with($entry->getStringId(), self::VANILLA_PREFIX)){
				$this->customEntries[] = $entry;
			}
		}

		foreach($clientItems as $name => $_){
			if(isset($this->serverIds[$name])){
				$this->ids[$name] = $this->serverIds[$name];
			}
		}
		$usedIds = array_flip($this->ids);
		foreach($clientItems as $name => $_){
			if(isset($this->ids[$name])){
				continue;
			}
			$id = $this->serverIds[$upgrader->upgrade($name, 0)[0]] ?? null;
			if($id === null || isset($usedIds[$id])){
				$id = ++$nextId; //no longer exists on the server, but the client does not start without it
			}
			$this->ids[$name] = $id;
			$usedIds[$id] = true;
		}

		$this->buildVariants($upgrader);

		foreach($this->serverIds as $name => $id){
			if(!isset($usedIds[$id]) && !isset($this->serverToClient[$id]) && (!$hasCustomItems || str_starts_with($name, self::VANILLA_PREFIX))){
				$this->serverToClient[$id] = null;
			}
		}

		foreach($this->ids as $name => $id){
			if($id < self::FIRST_ITEM_ID && !isset($fixedClientIds[$name])){
				$fixedClientIds[$name] = ++$nextId; //a block of the server, but not of the client
			}
		}
		foreach($fixedClientIds as $name => $fixedId){
			$this->fixedIds[$this->ids[$name]] = $fixedId;
			$this->idsByFixedId[$fixedId] = $this->ids[$name];
		}
	}

	private function buildVariants(ItemIdMetaUpgrader $upgrader) : void{
		foreach($this->ids as $name => $clientId){
			foreach($this->getVariantMetas($upgrader, $name) as $meta){
				$serverName = $upgrader->upgrade($name, $meta)[0];
				$serverId = $this->serverIds[$serverName] ?? null;
				if($serverId === null || $serverId === $clientId){
					continue;
				}
				$this->clientToServer[$clientId][$meta] = $serverId;
				if(!isset($this->clientItems[$serverName]) && in_array($meta, $this->knownMetas[$name] ?? [$meta], true)){
					$this->serverToClient[$serverId] ??= [$clientId, $meta];
				}
			}
		}
	}

	/** @return list<int> */
	private function getVariantMetas(ItemIdMetaUpgrader $upgrader, string $name) : array{
		$metas = [];
		foreach($upgrader->getSchemas() as $schema){
			$metas += $schema->getRemappedMetas()[mb_strtolower($name, 'US-ASCII')] ?? [];
			$name = $schema->renameId($name) ?? $name;
		}
		return array_keys($metas);
	}

	/** @return list<ItemTableEntry> */
	public function getTableEntries() : array{
		$entries = [];
		foreach($this->ids as $name => $id){
			$entries[] = new ItemTableEntry($name, $this->fixedIds[$id] ?? $id, $this->clientItems[$name]);
		}
		foreach($this->customEntries as $entry){
			$entries[] = new ItemTableEntry($entry->getStringId(), $entry->getNumericId(), $entry->isComponentBased());
		}
		return $entries;
	}

	/** @return list<ItemTypeEntry> */
	public function getRegistryEntries() : array{
		$entries = [];
		foreach($this->ids as $name => $id){
			$entry = $this->serverEntries[$id] ?? null;
			$entries[] = $entry !== null ?
				self::convertEntry($name, $this->fixedIds[$id] ?? $id, $entry) :
				new ItemTypeEntry($name, $this->fixedIds[$id] ?? $id, false, self::VERSION_NONE, self::EMPTY_NBT);
		}
		return [...$entries, ...$this->getCustomEntries()];
	}

	/** @return list<ItemTypeEntry> */
	public function getCustomEntries() : array{
		$entries = [];
		foreach($this->customEntries as $entry){
			$entries[] = self::convertEntry($entry->getStringId(), $entry->getNumericId(), $entry);
		}
		return $entries;
	}

	private static function convertEntry(string $name, int $id, ServerItemTypeEntry $entry) : ItemTypeEntry{
		return new ItemTypeEntry($name, $id, $entry->isComponentBased(), $entry->getVersion(), $entry->getComponentNbt()->getEncodedNbt());
	}

	public function isKnown(int $serverId) : bool{
		return !array_key_exists($serverId, $this->serverToClient) || $this->serverToClient[$serverId] !== null;
	}

	public function getServerId(string $name) : ?int{
		return $this->serverIds[$name] ?? null;
	}

	/** @return array{int, int} */
	public function serverToClient(int $serverId, int $meta) : array{
		[$id, $meta] = $this->isKnown($serverId) ?
			$this->serverToClient[$serverId] ?? [$serverId, $meta] :
			[$this->ids[self::PLACEHOLDER] ?? 0, 0];
		return [$this->fixedIds[$id] ?? $id, $meta];
	}

	/** @return array{int, int} */
	public function clientToServer(int $clientId, int $meta) : array{
		$clientId = $this->idsByFixedId[$clientId] ?? $clientId;
		$serverId = $this->clientToServer[$clientId][$meta] ?? null;
		if($serverId !== null){
			return [$serverId, 0];
		}
		return [$clientId, $meta];
	}

	public function translateStack(ItemStack $stack, bool $inbound, \Closure $translateBlockId, int $placeholderBlockId) : ItemStack{
		if($stack->id === 0){
			return $stack;
		}
		[$id, $meta] = $inbound ? $this->clientToServer($stack->id, $stack->meta) : $this->serverToClient($stack->id, $stack->meta);
		return new ItemStack(
			$id,
			$meta,
			$stack->count,
			$inbound || $this->isKnown($stack->id) ? $translateBlockId($stack->blockRuntimeId) : $placeholderBlockId,
			$stack->rawExtraData
		);
	}

	/** @return array{int, int} */
	public function translateIngredient(int $serverId, int $meta) : array{
		[$id, $meta] = $this->serverToClient[$serverId] ?? [$serverId, $meta];
		return [$this->fixedIds[$id] ?? $id, $meta];
	}
}