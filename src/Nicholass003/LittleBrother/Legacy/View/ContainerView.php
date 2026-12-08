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

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerClosePacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerSetDataPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use pocketmine\block\inventory\BlockInventory;
use pocketmine\block\inventory\ChestInventory;
use pocketmine\block\inventory\CraftingTableInventory;
use pocketmine\block\inventory\DoubleChestInventory;
use pocketmine\block\inventory\FurnaceInventory;
use pocketmine\block\tile\Furnace;
use pocketmine\crafting\FurnaceType;
use pocketmine\inventory\Inventory;
use pocketmine\player\Player;
use function array_fill;
use function array_push;
use function count;
use function ceil;
use function floor;

final class ContainerView implements View{
	private const WINDOW = 2;
	private const TYPE_CHEST = 0;
	private const TYPE_WORKBENCH = 1;
	private const TYPE_FURNACE = 2;
	private const WORKBENCH_SLOTS = 10;
	private const PROPERTY_COOKING = 0;
	private const PROPERTY_FIRE = 1;
	private const FURNACE_SCALE = 200;

	public function __construct(private ItemMapper $items){}

	public function update(Connection $connection, Player $player) : array{
		$window = $player->getCurrentWindow();
		$open = $connection->container;
		$packets = [];

		if($open !== null && $open["inventory"] !== $window){
			$close = new ContainerClosePacket();
			$close->windowid = $open["window"];
			$packets[] = $close;
			$connection->container = $open = null;
			$connection->transaction = [];
			$connection->transactionStarted = null;
		}

		if($window !== null && $open === null){
			return [...$packets, ...$this->open($connection, $player, $window)];
		}
		if($open !== null){
			array_push($packets, ...$this->changes($connection, $open));
		}
		return $packets;
	}

	public function close(Connection $connection, Player $player, ContainerClosePacket $packet) : void{
		if($connection->container !== null && $connection->container["window"] === $packet->windowid){
			$connection->container = null;
			$connection->transaction = [];
			$connection->transactionStarted = null;
			$player->removeCurrentWindow();
		}
	}

	/** @return Packet[] */
	private function open(Connection $connection, Player $player, Inventory $window) : array{
		$type = match(true){
			$window instanceof ChestInventory, $window instanceof DoubleChestInventory => self::TYPE_CHEST,
			$window instanceof CraftingTableInventory => self::TYPE_WORKBENCH,
			$window instanceof FurnaceInventory && $window->getFurnaceType() === FurnaceType::FURNACE => self::TYPE_FURNACE,
			default => null
		};
		if($type === null || !($window instanceof BlockInventory)){
			$player->removeCurrentWindow();
			return [];
		}
		//the grid of a crafting table lives in the client
		$mirrored = $type !== self::TYPE_WORKBENCH;
		$slots = $mirrored ? $this->slots($window) : array_fill(0, self::WORKBENCH_SLOTS, ItemMapper::empty());

		$holder = $window->getHolder();
		$opening = new ContainerOpenPacket();
		$opening->windowid = self::WINDOW;
		$opening->type = $type;
		$opening->slots = count($slots);
		$opening->x = $holder->getFloorX();
		$opening->y = $holder->getFloorY();
		$opening->z = $holder->getFloorZ();
		$content = new ContainerSetContentPacket();
		$content->windowid = self::WINDOW;
		$content->slots = $slots;
		$connection->container = ["window" => self::WINDOW, "inventory" => $window, "items" => $mirrored ? $slots : [], "data" => []];
		return [$opening, $content];
	}

	/**
	 * @param array{window: int, inventory: Inventory, items: ItemStack[], data: int[]} $open
	 *
	 * @return Packet[]
	 */
	private function changes(Connection $connection, array $open) : array{
		$packets = [];
		$inventory = $open["inventory"];
		if(!($inventory instanceof CraftingTableInventory)){
			$slots = $this->slots($inventory);
			foreach($slots as $slot => $item){
				if(!InventoryView::same($item, $open["items"][$slot] ?? null)){
					$packet = new ContainerSetSlotPacket();
					$packet->windowid = $open["window"];
					$packet->slot = $slot;
					$packet->hotbarSlot = 0;
					$packet->item = $item;
					$packets[] = $packet;
				}
			}
			$connection->container["items"] = $slots;
		}
		if($inventory instanceof FurnaceInventory){
			array_push($packets, ...$this->furnace($connection, $open, $inventory));
		}
		return $packets;
	}

	/**
	 * @param array{window: int, inventory: Inventory, items: ItemStack[], data: int[]} $open
	 *
	 * @return Packet[]
	 */
	private function furnace(Connection $connection, array $open, FurnaceInventory $inventory) : array{
		$holder = $inventory->getHolder();
		$tile = $holder->getWorld()->getTile($holder);
		if(!($tile instanceof Furnace)){
			return [];
		}
		//the tile keeps its timers to itself
		$read = fn(string $name) : int => (new \ReflectionProperty(Furnace::class, $name))->getValue($tile);
		$cooking = (int) floor($read("cookTime") * self::FURNACE_SCALE / $inventory->getFurnaceType()->getCookDurationTicks());
		$max = $read("maxFuelTime");
		$fire = $max > 0 ? (int) ceil($read("remainingFuelTime") / $max * self::FURNACE_SCALE) : 0;

		$packets = [];
		foreach([self::PROPERTY_COOKING => $cooking, self::PROPERTY_FIRE => $fire] as $property => $value){
			if(($open["data"][$property] ?? null) !== $value){
				$packet = new ContainerSetDataPacket();
				$packet->windowid = $open["window"];
				$packet->property = $property;
				$packet->value = $value;
				$packets[] = $packet;
				$connection->container["data"][$property] = $value;
			}
		}
		return $packets;
	}

	/** @return ItemStack[] */
	private function slots(Inventory $inventory) : array{
		$slots = [];
		for($slot = 0; $slot < $inventory->getSize(); ++$slot){
			$slots[$slot] = $this->items->toLegacy($inventory->getItem($slot));
		}
		return $slots;
	}
}