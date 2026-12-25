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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\CreativeItemEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RecipeType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\network\mcpe\protocol\types\inventory\ContainerIds;
use pocketmine\network\mcpe\protocol\types\inventory\WindowTypes;
use function array_fill;
use function array_map;
use function array_push;
use function array_values;
use function count;
use function range;

final class WindowConverter{
	public const HOTBAR_SIZE = 9;

	private const CREATIVE_WINDOW = 121;
	private const LAST_WINDOW_TYPE = WindowTypes::HOPPER;
	private const CRAFTING_TABLE = "crafting_table";
	private const FURNACE = "furnace";

	/** @return list<Packet\Packet> */
	public function convertOpen(TransitionSession $session, Packet\ContainerOpenPacket $packet) : array{
		if($packet->windowType === WindowTypes::WORKBENCH){
			$session->craftingWindowId = $packet->windowId; //the client opens it by itself
			return [];
		}
		$type = $packet->windowType === WindowTypes::BLAST_FURNACE || $packet->windowType === WindowTypes::SMOKER ? WindowTypes::FURNACE : $packet->windowType;
		if($type < 0 || $type > self::LAST_WINDOW_TYPE){
			return [];
		}
		$result = new Transition\ContainerOpenPacket();
		$result->windowId = $packet->windowId;
		$result->windowType = $type;
		$result->blockPosition = $packet->blockPosition;
		$result->actorUniqueId = $packet->actorUniqueId;
		if($session->protocol < ProtocolVersion::EVERYTHING_BATCHED){
			$session->pendingWindow = $result; //the number of slots is not known before the contents
			return [];
		}
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertClose(TransitionSession $session, Packet\ContainerClosePacket $packet) : array{
		if($session->pendingWindow?->windowId === $packet->windowId){
			$session->pendingWindow = null;
			return [];
		}
		if($session->craftingWindowId === $packet->windowId){
			$session->craftingWindowId = -1;
		}
		$result = new Transition\ContainerClosePacket();
		$result->windowId = $packet->windowId;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertData(TransitionSession $session, Packet\ContainerSetDataPacket $packet) : array{
		$result = new Transition\ContainerSetDataPacket();
		$result->windowId = $packet->windowId;
		$result->property = $packet->property;
		$result->value = $packet->value;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertContent(TransitionSession $session, Packet\InventoryContentPacket $packet) : array{
		if(!self::isKnownWindow($packet->windowId) || $packet->windowId === $session->craftingWindowId){
			return [];
		}
		$packets = [];
		if($session->pendingWindow?->windowId === $packet->windowId){
			$session->pendingWindow->slotCount = count($packet->items);
			$packets[] = $session->pendingWindow;
			$session->pendingWindow = null;
		}
		$result = new Transition\ContainerSetContentPacket();
		$result->windowId = $packet->windowId;
		$result->actorUniqueId = $session->actorIdToClient($session->ownActorId);
		$result->slots = array_values(array_map(static fn(ItemStackWrapper $wrapper) : ItemStack => $wrapper->itemStack, $packet->items));
		if($packet->windowId === ContainerIds::INVENTORY){
			array_push($result->slots, ...array_fill(0, self::HOTBAR_SIZE, new ItemStack(0, 0, 0, 0, "")));
			$result->hotbar = range(self::HOTBAR_SIZE, self::HOTBAR_SIZE * 2 - 1);
		}
		$packets[] = $result;
		return $packets;
	}

	/** @return list<Packet\Packet> */
	public function convertSlot(TransitionSession $session, Packet\InventorySlotPacket $packet) : array{
		if(!self::isKnownWindow($packet->windowId) || $packet->windowId === $session->craftingWindowId){
			return [];
		}
		$result = new Transition\ContainerSetSlotPacket();
		$result->windowId = $packet->windowId;
		$result->slot = $packet->inventorySlot;
		$result->hotbarSlot = 0;
		$result->item = $packet->item->itemStack;
		return [$result];
	}

	private static function isKnownWindow(int $windowId) : bool{
		return $windowId <= ContainerIds::LAST || $windowId === ContainerIds::ARMOR;
	}

	/** @return list<Packet\Packet> */
	public function convertCreative(TransitionSession $session, Packet\CreativeContentPacket $packet) : array{
		$result = new Transition\ContainerSetContentPacket();
		$result->windowId = self::CREATIVE_WINDOW;
		$result->actorUniqueId = $session->actorIdToClient($session->ownActorId);
		$result->slots = array_values(array_map(static fn(CreativeItemEntry $entry) : ItemStack => $entry->item, $packet->items));
		return [$result];
	}

	/** @return list<Packet\Packet> */
	public function convertRecipes(TransitionSession $session, Packet\CraftingDataPacket $packet) : array{
		$result = new Transition\CraftingDataPacket();
		$result->cleanRecipes = true;
		foreach($packet->recipesWithTypeIds as $recipe){
			if(self::isKnownRecipe($recipe)){
				$result->recipes[] = $recipe;
			}
		}
		return [$result];
	}

	private static function isKnownRecipe(RecipeWithTypeId $recipe) : bool{
		return match(true){
			$recipe instanceof ShapelessRecipe => $recipe->typeId === RecipeType::SHAPELESS && $recipe->blockName === self::CRAFTING_TABLE && count($recipe->outputs) === 1,
			$recipe instanceof ShapedRecipe => $recipe->typeId === RecipeType::SHAPED && $recipe->blockName === self::CRAFTING_TABLE,
			$recipe instanceof FurnaceRecipe => $recipe->blockName === self::FURNACE,
			default => false
		};
	}
}