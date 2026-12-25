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

use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Convert\Block\RuntimeBlockMapper;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\item\BlockItemIdMap;
use pocketmine\data\bedrock\item\ItemTypeDeserializeException;
use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\utils\Filesystem;
use pocketmine\world\format\io\GlobalItemDataHandlers;
use function array_filter;
use function array_map;
use function array_values;
use function in_array;
use function is_array;
use function json_decode;
use const JSON_THROW_ON_ERROR;

final class ItemTableManager{

	private const FIRST_PROTOCOL_WITHOUT_TABLE = ProtocolVersion::BE_1_21_110;

	/** @var array<int, ItemTable> */
	private array $tables = [];

	/** @var array<int, int> */
	private array $placeholderBlockIds = [];

	/** @var array<int, array<int, int>>|null */
	private ?array $creativeBlockIds = null;

	/** @var array<int, bool> */
	private array $durableIds = [];

	public function __construct(
		private BedrockDataManager $dataManager,
		private RuntimeBlockMapper $blockMapper
	){}

	public function get(int $protocol) : ?ItemTable{
		if($protocol >= self::FIRST_PROTOCOL_WITHOUT_TABLE || in_array($protocol, ProtocolVersion::LEGACY_PROTOCOLS, true)){
			return null;
		}
		$protocol = ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol;
		return $this->tables[$protocol] ??= $this->build($protocol);
	}

	private function build(int $protocol) : ItemTable{
		$items = json_decode(Filesystem::fileGetContents($this->dataManager->get($protocol)->requiredItemList()), true, flags: JSON_THROW_ON_ERROR);
		if(!is_array($items)){
			throw new \RuntimeException("Invalid item list of protocol $protocol");
		}
		$ids = array_map(static fn(array $entry) : int => $entry["runtime_id"], $items);
		$hasServerIds = $protocol >= ProtocolVersion::SERVER_ITEM_IDS;
		return new ItemTable(
			array_map(static fn(array $entry) : bool => (bool) ($entry["component_based"] ?? false), $items),
			array_values(TypeConverter::getInstance()->getItemTypeDictionary()->getEntries()),
			GlobalItemDataHandlers::getUpgrader()->getIdMetaUpgrader(),
			//the id of a block item belongs to its block, the client does not take another one
			$hasServerIds ? array_filter($ids, static fn(int $id) => $id < ItemTable::FIRST_ITEM_ID) : $ids,
			$hasServerIds,
			array_filter(array_map(static fn(array $entry) : ?array => $entry["metas"] ?? null, $items))
		);
	}

	public function isDurable(int $serverId) : bool{
		return $this->durableIds[$serverId] ??= self::getServerItem($serverId) instanceof Durable;
	}

	private static function getServerItem(int $serverId) : ?Item{
		try{
			$name = TypeConverter::getInstance()->getItemTypeDictionary()->fromIntId($serverId);
			return GlobalItemDataHandlers::getDeserializer()->deserializeType(new SavedItemData($name));
		}catch(\InvalidArgumentException | ItemTypeDeserializeException){
			return null;
		}
	}

	private function getServerBlockName(int $serverId) : ?string{
		try{
			$name = TypeConverter::getInstance()->getItemTypeDictionary()->fromIntId($serverId);
		}catch(\InvalidArgumentException){
			return null;
		}
		return BlockItemIdMap::getInstance()->lookupBlockId($name);
	}

	public function isBlockItem(int $serverId) : bool{
		return $this->getServerBlockName($serverId) !== null;
	}

	public function getServerBlockId(int $serverId, int $meta) : ?int{
		$name = $this->getServerBlockName($serverId);
		if($name === null){
			return null;
		}
		//not every item uses the first state of its block, like torches
		$this->creativeBlockIds ??= $this->buildCreativeBlockIds();
		return $this->creativeBlockIds[$serverId][$meta]
			?? TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary()->lookupStateIdFromIdMeta($name, $meta);
	}

	/** @return array<int, array<int, int>> */
	private function buildCreativeBlockIds() : array{
		$ids = [];
		foreach(CreativeInventory::getInstance()->getAll() as $item){
			$stack = TypeConverter::getInstance()->coreItemStackToNet($item);
			$ids[$stack->getId()][$stack->getMeta()] ??= $stack->getBlockRuntimeId();
		}
		return $ids;
	}

	public function getPlaceholderBlockId(int $protocol) : int{
		return $this->placeholderBlockIds[$protocol] ??= $this->blockMapper->serverToClient(
			$protocol,
			TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary()->lookupStateIdFromData(BlockStateData::current("minecraft:info_update", [])) ?? 0
		);
	}
}
