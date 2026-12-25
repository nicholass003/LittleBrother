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

namespace Nicholass003\LittleBrother\Protocol\Transition;

use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\block\tile\FlowerPot;
use pocketmine\block\tile\ItemFrame;
use pocketmine\block\tile\Sign;
use pocketmine\block\tile\Tile;
use pocketmine\nbt\LittleEndianNbtSerializer;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use function array_pad;
use function explode;
use function implode;
use function in_array;

final class TileConverter{
	private const SIGN = "Sign";
	private const FLOWER_POT = "FlowerPot";
	private const ITEM_FRAME = "ItemFrame";
	private const SIGN_LINES = 4;

	private const TILES = ["Beacon", "BrewingStand", "Cauldron", "Chest", "EnchantTable", "EnderChest", self::FLOWER_POT, "Furnace", "Hopper", self::ITEM_FRAME, "MobSpawner", "ShulkerBox", self::SIGN, "Skull"];

	public function __construct(
		private ItemTableManager $itemTables
	){}

	public function convert(int $protocol, string $tiles) : string{
		if($tiles === ""){
			return "";
		}
		$roots = [];
		foreach((new NetworkNbtSerializer())->readMultiple($tiles) as $root){
			$tile = $root->mustGetCompoundTag();
			$id = $tile->getString(Tile::TAG_ID, "");
			if(!in_array($id, self::TILES, true)){
				continue;
			}
			match($id){
				self::SIGN => $this->convertSign($tile),
				self::FLOWER_POT => $this->convertFlowerPot($protocol, $tile),
				self::ITEM_FRAME => $this->convertItemFrame($protocol, $tile),
				default => null
			};
			$roots[] = $root;
		}
		return ($protocol < ProtocolVersion::VARINTS ? new LittleEndianNbtSerializer() : new NetworkNbtSerializer())->writeMultiple($roots);
	}

	private function convertSign(CompoundTag $tile) : void{
		$lines = array_pad(explode("\n", $tile->getString(Sign::TAG_TEXT_BLOB, "")), self::SIGN_LINES, "");
		for($i = 0; $i < self::SIGN_LINES; $i++){
			$tile->setString("Text" . ($i + 1), $lines[$i]);
		}
		$tile->removeTag(Sign::TAG_FRONT_TEXT, Sign::TAG_BACK_TEXT, Sign::TAG_TEXT_BLOB, Sign::TAG_TEXT_COLOR, Sign::TAG_GLOWING_TEXT, Sign::TAG_LEGACY_BUG_RESOLVE);
	}

	public static function readSign(int $protocol, string $nbt) : ?string{
		$tile = ($protocol < ProtocolVersion::VARINTS ? new LittleEndianNbtSerializer() : new NetworkNbtSerializer())->read($nbt)->mustGetCompoundTag();
		if($tile->getString(Tile::TAG_ID, "") !== self::SIGN){
			return null;
		}
		$lines = [];
		for($i = 1; $i <= self::SIGN_LINES; $i++){
			$lines[] = $tile->getString("Text$i", "");
		}
		return (new NetworkNbtSerializer())->write(new TreeRoot(CompoundTag::create()->setString(Tile::TAG_ID, self::SIGN)->setString(Sign::TAG_TEXT_BLOB, implode("\n", $lines))));
	}

	private function convertFlowerPot(int $protocol, CompoundTag $tile) : void{
		$plant = $tile->getCompoundTag(FlowerPot::TAG_PLANT_BLOCK);
		$tile->removeTag(FlowerPot::TAG_PLANT_BLOCK);
		[$id, $meta] = $plant !== null ? $this->getItemId($protocol, $plant->getString("name", ""), 0) : [0, 0];
		$tile->setShort("item", $id);
		$tile->setInt("mData", $meta);
	}

	private function convertItemFrame(int $protocol, CompoundTag $tile) : void{
		$tile->setByte(ItemFrame::TAG_ITEM_ROTATION, (int) ($tile->getTag(ItemFrame::TAG_ITEM_ROTATION)?->getValue() / 45));
		$item = $tile->getCompoundTag(ItemFrame::TAG_ITEM);
		if($item === null){
			return;
		}
		[$id, $meta] = $this->getItemId($protocol, $item->getString("Name", ""), $item->getShort("Damage", 0));
		$tile->removeTag(ItemFrame::TAG_ITEM);
		if($id !== 0){
			$tile->setTag(ItemFrame::TAG_ITEM, CompoundTag::create()->setShort("id", $id)->setShort("Damage", $meta)->setByte("Count", 1));
		}
	}

	/** @return array{int, int} */
	private function getItemId(int $protocol, string $name, int $meta) : array{
		$table = $this->itemTables->get($protocol);
		$serverId = $table?->getServerId($name);
		return $table !== null && $serverId !== null ? $table->serverToClient($serverId, $meta) : [0, 0];
	}
}
