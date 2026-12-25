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

use Nicholass003\LittleBrother\Protocol\OlderClientTransactions;
use pocketmine\block\inventory\CraftingTableInventory;
use pocketmine\crafting\CraftingRecipe;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\PlayerInventory;
use pocketmine\inventory\transaction\action\CreateItemAction;
use pocketmine\inventory\transaction\action\DestroyItemAction;
use pocketmine\inventory\transaction\action\DropItemAction;
use pocketmine\inventory\transaction\action\InventoryAction;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\inventory\transaction\CraftingTransaction;
use pocketmine\inventory\transaction\InventoryTransaction;
use pocketmine\inventory\transaction\TransactionValidationException;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\network\mcpe\InventoryManager;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\types\inventory\ContainerIds;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\player\Player;
use function count;
use function min;

//these clients only tell what a slot has become, the changes are collected until no item is created or lost
final class ClaimedInventory{
	private const MAX_CLAIMS = 100;
	private const HOTBAR_SIZE = WindowConverter::HOTBAR_SIZE;
	private const SMALL_GRID_WIDTH = 2;
	private const SMALL_GRID_SLOTS = 4;

	/** @var array<string, SlotClaim> */
	private array $claims = [];

	private int $changes = 0;

	public function __construct(
		private NetworkSession $session,
		private Player $player,
		private InventoryManager $manager,
		private RecipeIndex $recipes
	){}

	public function hasClaims() : bool{
		return $this->claims !== [];
	}

	public function getChanges() : int{
		return $this->changes;
	}

	public function reset() : void{
		$this->claims = [];
		$this->manager->requestSyncAll();
	}

	/** Items that are missing may still be in the crafting grid, which exists on the client only. */
	public function hasUnknownItems() : bool{
		foreach($this->getDifferences() as [, $count]){
			if($count > 0){
				return true;
			}
		}
		return false;
	}

	public function handle(NetworkInventoryAction $action) : void{
		$converter = $this->session->getTypeConverter();
		$this->changes++;
		match(true){
			$action->sourceType === NetworkInventoryAction::SOURCE_CONTAINER => $this->claim($action->windowId ?? ContainerIds::NONE, $action->inventorySlot, $converter->netItemStackToCore($action->newItem->getItemStack())),
			$action->sourceType === NetworkInventoryAction::SOURCE_WORLD => $this->drop($converter->netItemStackToCore($action->newItem->getItemStack())),
			$action->sourceType === NetworkInventoryAction::SOURCE_TODO && $action->windowId === OlderClientTransactions::WINDOW_CRAFTING_RESULT => $this->craft($converter->netItemStackToCore($action->oldItem->getItemStack())),
			default => throw new TransactionValidationException("Unexpected action of type $action->sourceType")
		};
	}

	public function equip(int $hotbarSlot, int $inventorySlot, Item $item) : void{
		$inventory = $this->player->getInventory();
		if($hotbarSlot >= self::HOTBAR_SIZE){
			return;
		}
		$held = $inventory->getItem($hotbarSlot);
		if(!$item->isNull() && !$this->player->hasFiniteResources()){
			if(!$held->equals($item)){
				$this->execute(new InventoryTransaction($this->player, $this->createCreativeActions($inventory, $hotbarSlot, $item)));
			}
			return;
		}
		if($inventorySlot === $hotbarSlot || !$inventory->slotExists($inventorySlot)){
			return;
		}
		//every hotbar slot belongs to one slot of the inventory on the server
		$source = $inventory->getItem($inventorySlot);
		$this->execute(new InventoryTransaction($this->player, [
			new SlotChangeAction($inventory, $hotbarSlot, $held, $source),
			new SlotChangeAction($inventory, $inventorySlot, $source, $held)
		]));
		$this->reset();
	}

	private function claim(int $windowId, int $netSlot, Item $item) : void{
		$location = $this->manager->locateWindowAndSlot($windowId, $netSlot);
		if($location === null || !$location[0]->slotExists($location[1])){
			throw new TransactionValidationException("No open window $windowId with slot $netSlot");
		}
		[$inventory, $slot] = $location;
		if(!$this->player->hasFiniteResources() && $inventory instanceof PlayerInventory){
			if(!$inventory->getItem($slot)->equalsExact($item)){
				$this->execute(new InventoryTransaction($this->player, $this->createCreativeActions($inventory, $slot, $item)));
			}
			return;
		}
		if(count($this->claims) >= self::MAX_CLAIMS){
			throw new TransactionValidationException("Too many changed slots");
		}
		$claim = new SlotClaim($inventory, $slot, $item->isNull() ? $item : $this->findServerItem($item, $inventory));
		$this->claims[$claim->getKey()] = $claim;
		$this->settle();
	}

	/** @return list<InventoryAction> */
	private function createCreativeActions(Inventory $inventory, int $slot, Item $item) : array{
		$old = $inventory->getItem($slot);
		$actions = [new SlotChangeAction($inventory, $slot, $old, $item)];
		if(!$old->isNull()){
			$actions[] = new DestroyItemAction($old);
		}
		if(!$item->isNull()){
			$actions[] = new CreateItemAction($item);
		}
		return $actions;
	}

	//their items do not have everything the ones of the server have
	private function findServerItem(Item $item, ?Inventory $window = null) : Item{
		$similar = null;
		$inventories = [$this->player->getInventory(), $this->player->getArmorInventory()];
		if($window !== null){
			$inventories[] = $window;
		}
		foreach($this->claims as $claim){
			$inventories[] = $claim->inventory;
		}
		foreach($inventories as $inventory){
			foreach($inventory->getContents() as $serverItem){
				if($serverItem->canStackWith($item)){
					return $item;
				}
				if($serverItem->equals($item, true, false) && ($similar === null || self::getDamage($serverItem) === self::getDamage($item))){
					$similar = $serverItem;
				}
			}
		}
		if($similar === null){
			throw new TransactionValidationException("$item is not in an open inventory");
		}
		return (clone $similar)->setCount($item->getCount());
	}

	private static function getDamage(Item $item) : int{
		return $item instanceof Durable ? $item->getDamage() : 0;
	}

	/** @return list<array{Item, int}> */
	private function getDifferences() : array{
		$differences = [];
		foreach($this->claims as $claim){
			foreach([[$claim->inventory->getItem($claim->slot), -1], [$claim->item, 1]] as [$item, $sign]){
				if($item->isNull()){
					continue;
				}
				foreach($differences as $i => [$other, $count]){
					if($other->canStackWith($item)){
						$differences[$i][1] = $count + $sign * $item->getCount();
						continue 2;
					}
				}
				$differences[] = [$item, $sign * $item->getCount()];
			}
		}
		return $differences;
	}

	private function removeKnownClaims() : void{
		foreach($this->claims as $key => $claim){
			if($this->manager->getWindowId($claim->inventory) === null){
				throw new TransactionValidationException("The window of a changed slot is closed");
			}
			$current = $claim->inventory->getItem($claim->slot);
			if($current->equalsExact($claim->item) || ($current->isNull() && $claim->item->isNull())){
				unset($this->claims[$key]);
			}
		}
	}

	private function settle() : void{
		$this->removeKnownClaims();
		foreach($this->getDifferences() as [, $count]){
			if($count !== 0){
				return;
			}
		}
		if($this->claims === []){
			return;
		}
		$actions = [];
		foreach($this->claims as $claim){
			$actions[] = new SlotChangeAction($claim->inventory, $claim->slot, $claim->inventory->getItem($claim->slot), $claim->item);
		}
		$this->claims = [];
		$this->execute(new InventoryTransaction($this->player, $actions));
	}

	private function drop(Item $item) : void{
		if(!$this->player->hasFiniteResources() && $this->player->getCreativeInventory()->contains($item)){
			$this->execute(new InventoryTransaction($this->player, [new CreateItemAction($item), new DropItemAction($item)]));
			return;
		}
		$item = $this->findServerItem($item);
		foreach($this->getDifferences() as [$missing, $count]){
			if($count < 0 && $missing->canStackWith($item)){
				$this->dropMissing($item, min($item->getCount(), -$count));
				return;
			}
		}
		$inventory = $this->player->getInventory();
		foreach([$inventory->getHeldItemIndex() => $inventory->getItemInHand()] + $inventory->getContents() as $slot => $source){
			if($source->canStackWith($item) && $source->getCount() >= $item->getCount()){
				$this->execute(new InventoryTransaction($this->player, [
					new SlotChangeAction($inventory, $slot, $source, (clone $source)->setCount($source->getCount() - $item->getCount())),
					new DropItemAction($item)
				]));
				return;
			}
		}
		throw new TransactionValidationException("Not enough of $item to drop");
	}

	//takes the items from the slots that the client has emptied already
	private function dropMissing(Item $item, int $count) : void{
		$actions = [new DropItemAction((clone $item)->setCount($count))];
		foreach($this->claims as $claim){
			$source = $claim->inventory->getItem($claim->slot);
			$taken = min($count, $source->canStackWith($item) ? $source->getCount() - ($claim->item->canStackWith($item) ? $claim->item->getCount() : 0) : 0);
			if($taken > 0){
				$actions[] = new SlotChangeAction($claim->inventory, $claim->slot, $source, (clone $source)->setCount($source->getCount() - $taken));
				$count -= $taken;
			}
		}
		$this->execute(new InventoryTransaction($this->player, $actions));
		$this->settle();
	}

	private function craft(Item $result) : void{
		$grid = $this->player->getCraftingGrid();
		foreach($this->recipes->find($result, $grid) as $recipe){
			$slots = $this->fitsGrid($recipe) ? $this->takeIngredients($recipe) : null;
			if($slots !== null){
				$this->executeRecipe($recipe, $recipe->getResultsFor($grid), $slots);
				return;
			}
		}
		throw new TransactionValidationException("No recipe for $result with the items of the player");
	}

	private function fitsGrid(CraftingRecipe $recipe) : bool{
		if($this->player->getCurrentWindow() instanceof CraftingTableInventory){
			return true;
		}
		return $recipe instanceof ShapedRecipe ?
			$recipe->getWidth() <= self::SMALL_GRID_WIDTH && $recipe->getHeight() <= self::SMALL_GRID_WIDTH :
			count($recipe->getIngredientList()) <= self::SMALL_GRID_SLOTS;
	}

	/**
	 * @return array<int, Item>|null
	 */
	private function takeIngredients(CraftingRecipe $recipe) : ?array{
		$inventory = $this->player->getInventory();
		$contents = $inventory->getContents();
		$inGrid = [];
		foreach($this->claims as $claim){
			if($claim->inventory === $inventory && isset($contents[$claim->slot])){
				$inGrid[$claim->slot] = $contents[$claim->slot]->getCount() - ($claim->item->canStackWith($contents[$claim->slot]) ? $claim->item->getCount() : 0);
			}
		}
		$left = [];
		foreach($recipe->getIngredientList() as $ingredient){
			$from = null;
			foreach($contents as $slot => $item){
				if($item->isNull() || !$ingredient->accepts($item)){
					continue;
				}
				if(($inGrid[$slot] ?? 0) > 0){
					$from = $slot;
					break;
				}
				$from ??= $slot;
			}
			if($from === null){
				return null;
			}
			$inGrid[$from] = ($inGrid[$from] ?? 0) - 1;
			$left[$from] = $contents[$from] = (clone $contents[$from])->setCount($contents[$from]->getCount() - 1);
		}
		return $left;
	}

	/**
	 * @param Item[]           $results
	 * @param array<int, Item> $slots
	 */
	private function executeRecipe(CraftingRecipe $recipe, array $results, array $slots) : void{
		$inventory = $this->player->getInventory();
		$actions = [];
		$taken = [];
		foreach($slots as $slot => $item){
			$taken[$slot] = $item->isNull() ? VanillaItems::AIR() : $item;
		}
		foreach($results as $result){
			$slot = $this->findSlot($inventory, $result, $taken);
			if($slot === null){
				$actions[] = new DropItemAction($result);
				continue;
			}
			$current = $taken[$slot] ?? $inventory->getItem($slot);
			$taken[$slot] = (clone $result)->setCount($result->getCount() + ($current->isNull() ? 0 : $current->getCount()));
		}
		foreach($taken as $slot => $item){
			$actions[] = new SlotChangeAction($inventory, $slot, $inventory->getItem($slot), $item);
			if(isset($this->claims[SlotClaim::createKey($inventory, $slot)])){
				$this->manager->addPredictedSlotChange($inventory, $slot, $item); //the client has taken it out already
			}
		}
		try{
			(new CraftingTransaction($this->player, $this->recipes->getCraftingManager(), $actions, $recipe, 1))->execute();
		}finally{
			$this->manager->syncMismatchedPredictedSlotChanges();
		}
		$this->settle();
	}

	/** @param array<int, Item> $changed */
	private function findSlot(Inventory $inventory, Item $result, array $changed) : ?int{
		foreach($this->claims as $claim){
			if($claim->inventory === $inventory && $claim->item->canStackWith($result)){
				$current = $changed[$claim->slot] ?? $inventory->getItem($claim->slot);
				if($current->isNull() || ($current->canStackWith($result) && $current->getCount() < $claim->item->getCount())){
					return $claim->slot;
				}
			}
		}
		$empty = null;
		for($slot = 0; $slot < $inventory->getSize(); $slot++){
			$item = $changed[$slot] ?? $inventory->getItem($slot);
			if($item->isNull()){
				if(!isset($changed[$slot])){
					$empty ??= $slot;
				}
			}elseif($item->canStackWith($result) && $item->getCount() + $result->getCount() <= $item->getMaxStackSize()){
				return $slot;
			}
		}
		return $empty;
	}

	private function execute(InventoryTransaction $transaction) : void{
		$this->player->setUsingItem(false);
		$this->manager->addTransactionPredictedSlotChanges($transaction);
		try{
			$transaction->execute();
		}finally{
			$this->manager->syncMismatchedPredictedSlotChanges();
		}
	}
}
