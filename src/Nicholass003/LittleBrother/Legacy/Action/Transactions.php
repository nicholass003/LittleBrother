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

namespace Nicholass003\LittleBrother\Legacy\Action;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\View\InventoryView;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use pocketmine\inventory\Inventory;
use pocketmine\item\Armor;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use function count;
use function microtime;

final class Transactions{
	private const TIMEOUT = 2.0;

	public function __construct(private ItemMapper $items){}

	public function propose(Connection $connection, Player $player, ContainerSetSlotPacket $packet) : void{
		$window = $packet->windowid;
		$size = $this->inventory($connection, $player, $window)?->getSize() ?? 0; //windows that are not open have none
		if($packet->slot < 0 || $packet->slot >= $size){
			return;
		}
		$this->expire($connection);
		$key = $window . ":" . $packet->slot;
		if(InventoryView::same($this->items->toLegacy($this->current($connection, $player, $window, $packet->slot)), $packet->item)){
			//what the server has already, such as the answer to its own update
			unset($connection->transaction[$key]);
			return;
		}
		$connection->transactionStarted ??= microtime(true);
		$connection->transaction[$key] = [$window, $packet->slot, $packet->item];
		$this->execute($connection, $player);
	}

	public function expire(Connection $connection) : void{
		if($connection->transactionStarted !== null && microtime(true) - $connection->transactionStarted > self::TIMEOUT){
			$this->clear($connection);
			$connection->resyncInventory = true;
		}
	}

	private function execute(Connection $connection, Player $player) : void{
		/** @var array<string, int> $left what the slots lose, by item */
		$left = [];
		/** @var array<string, int> $arrived */
		$arrived = [];
		/** @var array<string, Item> $sources an item of each kind in the slots */
		$sources = [];
		foreach($connection->transaction as [$window, $slot, $proposed]){
			$current = $this->current($connection, $player, $window, $slot);
			$legacy = $this->items->toLegacy($current);
			if($legacy->id !== 0){
				$key = self::kind($legacy);
				$left[$key] = ($left[$key] ?? 0) + $legacy->count;
				$sources[$key] ??= $current;
			}
			if($proposed->id !== 0){
				$key = self::kind($proposed);
				$arrived[$key] = ($arrived[$key] ?? 0) + $proposed->count;
			}
		}
		foreach($left as $key => $count){
			if(($arrived[$key] ?? 0) !== $count){
				return; //not complete yet
			}
		}
		if(count($left) !== count($arrived)){
			return;
		}

		$changes = [];
		foreach($connection->transaction as [$window, $slot, $proposed]){
			$item = null;
			if($proposed->id !== 0){
				$source = $sources[self::kind($proposed)] ?? null;
				if($source === null || $proposed->count > $source->getMaxStackSize() || ($window === ContainerSetContentPacket::WINDOW_ARMOR && !self::fits($source, $slot))){
					$this->clear($connection);
					$connection->resyncInventory = true;
					return;
				}
				$item = (clone $source)->setCount($proposed->count);
			}
			$changes[] = [$window, $slot, $item];
		}
		$this->clear($connection);
		foreach($changes as [$window, $slot, $item]){
			$inventory = $this->inventory($connection, $player, $window);
			if($inventory === null){
				continue;
			}
			if($item === null){
				$inventory->clear($slot);
			}else{
				$inventory->setItem($slot, $item);
			}
		}
	}

	private function clear(Connection $connection) : void{
		$connection->transaction = [];
		$connection->transactionStarted = null;
	}

	private function current(Connection $connection, Player $player, int $window, int $slot) : Item{
		return $this->inventory($connection, $player, $window)?->getItem($slot) ?? VanillaItems::AIR();
	}

	private function inventory(Connection $connection, Player $player, int $window) : ?Inventory{
		return match(true){
			$window === ContainerSetContentPacket::WINDOW_INVENTORY => $player->getInventory(),
			$window === ContainerSetContentPacket::WINDOW_ARMOR => $player->getArmorInventory(),
			$connection->container !== null && $connection->container["window"] === $window => $connection->container["inventory"],
			default => null
		};
	}

	private static function fits(Item $item, int $slot) : bool{
		return $item instanceof Armor && $item->getArmorSlot() === $slot;
	}

	private static function kind(ItemStack $item) : string{
		return $item->id . ":" . $item->damage;
	}
}