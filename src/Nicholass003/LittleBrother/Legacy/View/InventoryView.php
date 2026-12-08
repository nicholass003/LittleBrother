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

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use pocketmine\player\Player;
use function range;

final class InventoryView implements View{
	public const SIZE = 36;
	public const HOTBAR = 9;
	private const ARMOR = 4;
	private const HOTBAR_OFFSET = 9;

	public function __construct(private ItemMapper $items){}

	/** @return Packet[] */
	public function contents(Connection $connection, Player $player) : array{
		$inventory = new ContainerSetContentPacket();
		$inventory->windowid = ContainerSetContentPacket::WINDOW_INVENTORY;
		$inventory->slots = $this->slots($player);
		$inventory->hotbar = range(self::HOTBAR_OFFSET, self::HOTBAR_OFFSET + self::HOTBAR - 1);

		$armor = new ContainerSetContentPacket();
		$armor->windowid = ContainerSetContentPacket::WINDOW_ARMOR;
		$armor->slots = $this->armor($player);

		$connection->inventory = $inventory->slots;
		$connection->armor = $armor->slots;
		$connection->heldSlot = $player->getInventory()->getHeldItemIndex();
		return [$inventory, $armor, $this->held($player)];
	}

	/** @return Packet[] the slots that differ from what the client was told */
	public function update(Connection $connection, Player $player) : array{
		if($connection->resyncInventory){
			$connection->resyncInventory = false;
			return $this->contents($connection, $player);
		}
		$packets = [];
		$slots = $this->slots($player);
		foreach($slots as $slot => $item){
			if(!self::same($item, $connection->inventory[$slot] ?? null)){
				$packet = new ContainerSetSlotPacket();
				$packet->windowid = ContainerSetContentPacket::WINDOW_INVENTORY;
				$packet->slot = $slot;
				$packet->hotbarSlot = 0;
				$packet->item = $item;
				$packets[] = $packet;
			}
		}
		$armor = $this->armor($player);
		foreach($armor as $slot => $item){
			if(!self::same($item, $connection->armor[$slot] ?? null)){
				$packet = new ContainerSetSlotPacket();
				$packet->windowid = ContainerSetContentPacket::WINDOW_ARMOR;
				$packet->slot = $slot;
				$packet->hotbarSlot = 0;
				$packet->item = $item;
				$packets[] = $packet;
			}
		}
		$heldSlot = $player->getInventory()->getHeldItemIndex();
		if($packets !== [] || $connection->heldSlot !== $heldSlot){
			$connection->heldSlot = $heldSlot;
			$connection->inventory = $slots;
			$connection->armor = $armor;
			$packets[] = $this->held($player);
		}
		return $packets;
	}

	public static function same(ItemStack $a, ?ItemStack $b) : bool{
		return $b !== null && $a->id === $b->id && $a->count === $b->count && $a->damage === $b->damage;
	}

	private function held(Player $player) : MobEquipmentPacket{
		$inventory = $player->getInventory();
		$packet = new MobEquipmentPacket();
		$packet->eid = 0;
		$packet->item = $this->items->toLegacy($inventory->getItemInHand());
		$packet->slot = self::HOTBAR_OFFSET + $inventory->getHeldItemIndex();
		$packet->selectedSlot = $inventory->getHeldItemIndex();
		return $packet;
	}

	/** @return ItemStack[] */
	private function slots(Player $player) : array{
		$slots = [];
		$inventory = $player->getInventory();
		for($slot = 0; $slot < self::SIZE; ++$slot){
			$slots[$slot] = $this->items->toLegacy($inventory->getItem($slot));
		}
		return $slots;
	}

	/** @return ItemStack[] helmet, chestplate, leggings and boots */
	private function armor(Player $player) : array{
		$armor = $player->getArmorInventory();
		return [
			$this->items->toLegacy($armor->getHelmet()),
			$this->items->toLegacy($armor->getChestplate()),
			$this->items->toLegacy($armor->getLeggings()),
			$this->items->toLegacy($armor->getBoots())
		];
	}
}