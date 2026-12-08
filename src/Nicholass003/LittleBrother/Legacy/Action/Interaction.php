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

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\DropItemPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\InteractPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\RemoveBlockPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy\UseItemPacket;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\View\BlockView;
use Nicholass003\LittleBrother\Legacy\View\InventoryView;
use pocketmine\entity\Living;
use pocketmine\item\ConsumableItem;
use pocketmine\item\VanillaItems;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use function microtime;

final class Interaction{
	private const NO_FACE = 0xff;
	private const EATING_TIME = 1.4;

	public function __construct(private BlockView $blocks){}

	/** @return Packet[] corrections for the client */
	public function breakBlock(Connection $connection, Player $player, RemoveBlockPacket $packet) : array{
		$position = new Vector3($packet->x, $packet->y, $packet->z);
		if($player->breakBlock($position)){
			return [];
		}
		$connection->resyncInventory = true;
		return $this->correct($player, [$position]);
	}

	/** @return Packet[] corrections for the client */
	public function useItem(Connection $connection, Player $player, UseItemPacket $packet) : array{
		if($packet->face === self::NO_FACE){
			//food and bows are used until the client lets go, a snowball is gone at once
			$player->useHeldItem();
			$connection->usingSince = microtime(true);
			return [];
		}
		if($packet->face < Facing::DOWN || $packet->face > Facing::EAST){
			return [];
		}
		$position = new Vector3($packet->x, $packet->y, $packet->z);
		if($player->interactBlock($position, $packet->face, new Vector3($packet->fx, $packet->fy, $packet->fz))){
			return [];
		}
		$connection->resyncInventory = true;
		return $this->correct($player, [$position, $position->getSide($packet->face)]);
	}

	public function hold(Connection $connection, Player $player, MobEquipmentPacket $packet) : void{
		if($packet->selectedSlot >= 0 && $packet->selectedSlot < InventoryView::HOTBAR){
			$inventory = $player->getInventory();
			$slot = $packet->slot - 9; //0.14 counts the slots of the hotbar from nine
			if($slot >= 0 && $slot < InventoryView::SIZE && $slot !== $packet->selectedSlot){
				$chosen = $inventory->getItem($slot);
				$inventory->setItem($slot, $inventory->getItem($packet->selectedSlot));
				$inventory->setItem($packet->selectedSlot, $chosen);
				//so the hotbar of the client points at the slots of the server again
				$connection->resyncInventory = true;
			}
			$inventory->setHeldItemIndex($packet->selectedSlot);
			$connection->heldSlot = $packet->selectedSlot;
		}
	}

	public function release(Connection $connection, Player $player) : void{
		$since = $connection->usingSince;
		$connection->usingSince = null;
		if($since === null){
			return;
		}
		if($player->getInventory()->getItemInHand() instanceof ConsumableItem){
			if(microtime(true) - $since >= self::EATING_TIME){
				$player->consumeHeldItem();
			}
			$player->setUsingItem(false);
		}else{
			$player->releaseHeldItem();
		}
	}

	public function attack(Player $player, InteractPacket $packet) : void{
		$target = $player->getWorld()->getEntity($packet->target);
		if($target instanceof Living && $target !== $player){
			$player->attackEntity($target);
		}
	}

	public function drop(Connection $connection, Player $player, DropItemPacket $packet) : void{
		$inventory = $player->getInventory();
		$item = $inventory->getItemInHand();
		if($item->isNull() || $packet->item->id === 0){
			$connection->resyncInventory = true;
			return;
		}
		$inventory->setItemInHand(VanillaItems::AIR());
		$player->dropItem($item);
	}

	/**
	 * @param Vector3[] $positions
	 * @return Packet[]
	 */
	private function correct(Player $player, array $positions) : array{
		$packets = [];
		foreach($positions as $position){
			$packet = $this->blocks->correct($player, $position->getFloorX(), $position->getFloorY(), $position->getFloorZ());
			if($packet !== null){
				$packets[] = $packet;
			}
		}
		return $packets;
	}
}