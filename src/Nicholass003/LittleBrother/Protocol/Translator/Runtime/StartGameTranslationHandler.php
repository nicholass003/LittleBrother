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

namespace Nicholass003\LittleBrother\Protocol\Translator\Runtime;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPaletteEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\LegacyBlockPaletteEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\PlayerMovementSettingsData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ServerAuthMovementMode;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\StartGamePacket;
use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use pocketmine\utils\Filesystem;
use function array_filter;
use function array_key_exists;
use function array_values;
use function assert;
use function count;
use function in_array;
use function is_array;
use function is_file;
use function json_decode;
use function str_starts_with;
use const JSON_THROW_ON_ERROR;

class StartGameTranslationHandler implements RuntimePacketHandler{

	/** @var array<int, list<BlockPaletteEntry>|null> */
	private array $clientVanillaPalettes = [];

	/** @var array<int, string> */
	private array $fullPalettes = [];

	/** @var array<int, list<LegacyBlockPaletteEntry>> */
	private array $legacyPalettes = [];

	public function __construct(
		private BedrockDataManager $dataManager,
		private ItemTableManager $itemTables
	){}

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof StartGamePacket);

		$itemTable = $this->itemTables->get($protocol);
		if($itemTable !== null){
			$packet->itemTable = $itemTable->getTableEntries();
		}

		if($protocol < ProtocolVersion::MOVEMENT_INPUT){
			$packet->movement = new PlayerMovementSettingsData(0, false, ServerAuthMovementMode::LEGACY_CLIENT_AUTHORITATIVE_V1);
		}

		if($protocol < ProtocolVersion::SENT_BLOCK_PALETTE){
			$packet->blockPalette = [];
			return;
		}

		if($protocol < ProtocolVersion::NBT_BLOCK_PALETTE){
			$packet->blockPalette = [];
			$packet->legacyBlockPalette = $this->legacyPalettes[$protocol] ??= $this->createLegacyPalette($protocol);
			return;
		}

		if($protocol < ProtocolVersion::BUILT_IN_BLOCK_PALETTE){
			$packet->blockPalette = [];
			$packet->blockPaletteNbt = $this->fullPalettes[$protocol] ??= $this->createFullPalette($protocol);
			return;
		}

		$before = count($packet->blockPalette);
		$mode = "kept";

		if($protocol !== ProtocolInfo::CURRENT_PROTOCOL){
			//the server's vanilla definitions follow its own schema, the client needs the ones of its version
			$vanilla = $this->getClientVanillaPalette($protocol);
			if($vanilla !== null){
				$packet->blockPalette = [...$this->withoutVanilla($packet->blockPalette), ...$vanilla];
				$mode = "vanilla replaced by client version";
			}elseif($protocol < ProtocolInfo::CURRENT_PROTOCOL){
				//older clients without definitions force close on the server's newest vanilla blocks
				$packet->blockPalette = $this->withoutVanilla($packet->blockPalette);
				$mode = "vanilla stripped";
			}else{
				$mode = "kept (no data_driven_blocks.nbt for client protocol)";
			}
		}

		Debugger::debug("StartGame blockPalette: protocol=$protocol server=" . ProtocolInfo::CURRENT_PROTOCOL . " entries $before -> " . count($packet->blockPalette)
			. " [$mode] hashes=" . ($packet->blockNetworkIdsAreHashes ? "true" : "false"));
	}

	/** @return mixed[] */
	private static function readJson(string $path) : array{
		$result = json_decode(Filesystem::fileGetContents($path), true, flags: JSON_THROW_ON_ERROR);
		if(!is_array($result)){
			throw new \RuntimeException("$path should contain an array");
		}
		return $result;
	}

	/** @return list<LegacyBlockPaletteEntry> */
	private function createLegacyPalette(int $protocol) : array{
		$data = $this->dataManager->get($protocol);
		$ids = self::readJson($data->blockIdMap());
		$metas = self::readJson($data->blockStateMetaMap());

		$palette = [];
		foreach((new NetworkNbtSerializer())->readMultiple(Filesystem::fileGetContents($data->canonicalBlockStates())) as $i => $root){
			$name = $root->mustGetCompoundTag()->getString("name");
			$palette[] = new LegacyBlockPaletteEntry($name, $metas[$i], $ids[$name] ?? 0);
		}
		return $palette;
	}

	private function createFullPalette(int $protocol) : string{
		$data = $this->dataManager->get(ProtocolVersion::PARENT_PROTOCOLS[$protocol] ?? $protocol);
		$ids = self::readJson($data->blockIdMap());

		$serializer = new NetworkNbtSerializer();
		$palette = new ListTag();
		foreach($serializer->readMultiple(Filesystem::fileGetContents($data->canonicalBlockStates())) as $root){
			$block = $root->mustGetCompoundTag();
			$palette->push(CompoundTag::create()
				->setTag("block", $block)
				->setShort("id", $ids[$block->getString("name")]));
		}
		return $serializer->write(new TreeRoot($palette));
	}

	/**
	 * @param BlockPaletteEntry[] $palette
	 * @return list<BlockPaletteEntry>
	 */
	private function withoutVanilla(array $palette) : array{
		return array_values(array_filter(
			$palette,
			static fn(BlockPaletteEntry $entry) : bool => !str_starts_with($entry->name, "minecraft:")
		));
	}

	/**
	 * @return list<BlockPaletteEntry>|null
	 */
	private function getClientVanillaPalette(int $protocol) : ?array{
		if(array_key_exists($protocol, $this->clientVanillaPalettes)){
			return $this->clientVanillaPalettes[$protocol];
		}

		if(!in_array($protocol, $this->dataManager->getSupportedProtocols(), true)){
			//no data folder at all (e.g. legacy clients)
			return $this->clientVanillaPalettes[$protocol] = null;
		}

		$file = $this->dataManager->get($protocol)->dataDrivenBlocks();
		if(!is_file($file)){
			return $this->clientVanillaPalettes[$protocol] = null;
		}

		$serializer = new NetworkNbtSerializer();
		$root = $serializer->read(Filesystem::fileGetContents($file))->mustGetCompoundTag();
		$list = $root->getListTag("blockPalette");
		if($list === null){
			throw new \RuntimeException("$file should contain a blockPalette ListTag");
		}

		$palette = [];
		foreach($list->getValue() as $entry){
			/** @var CompoundTag $entry */
			$states = $entry->getCompoundTag("states");
			if($states === null){
				throw new \RuntimeException("$file entry " . $entry->getString("name") . " has no states CompoundTag");
			}
			$palette[] = new BlockPaletteEntry($entry->getString("name"), $serializer->write(new TreeRoot($states)));
		}

		return $this->clientVanillaPalettes[$protocol] = $palette;
	}
}