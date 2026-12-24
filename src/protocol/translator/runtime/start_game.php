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

use Nicholass003\Axiom\Data\Type\BlockPaletteEntry;
use Nicholass003\Axiom\Packet\Packet;
use Nicholass003\Axiom\Packet\StartGamePacket;
use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\nbt\tag\CompoundTag;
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
use function is_file;
use function str_starts_with;

class StartGameTranslationHandler implements RuntimePacketHandler{

	/** @var array<int, list<BlockPaletteEntry>|null> */
	private array $clientVanillaPalettes = [];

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
