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

namespace Nicholass003\LittleBrother\Protocol;

use pocketmine\block\inventory\CraftingTableInventory;
use pocketmine\crafting\CraftingManager;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\inventory\transaction\action\CreateItemAction;
use pocketmine\inventory\transaction\action\DestroyItemAction;
use pocketmine\inventory\transaction\action\DropItemAction;
use pocketmine\inventory\transaction\action\InventoryAction;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\inventory\transaction\CraftingTransaction;
use pocketmine\inventory\transaction\InventoryTransaction;
use pocketmine\inventory\transaction\TransactionCancelledException;
use pocketmine\inventory\transaction\TransactionValidationException;
use pocketmine\network\mcpe\InventoryManager;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\types\inventory\ContainerIds;
use pocketmine\network\mcpe\protocol\types\inventory\NetworkInventoryAction;
use pocketmine\network\mcpe\protocol\types\inventory\NormalTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\UIInventorySlotOffset;
use pocketmine\player\Player;
use function count;

final class OlderClientTransactions implements Listener{

	private const MAX_ACTIONS = 50;

	private const WINDOW_ADD_INGREDIENT = -2;
	private const WINDOW_REMOVE_INGREDIENT = -3;
	public const WINDOW_CRAFTING_RESULT = -4;
	private const WINDOW_USE_INGREDIENT = -5;
	private const WINDOW_DROP_CONTENTS = -100;

	private const SLOT_DROP_ITEM = 0;
	private const SLOT_DELETE_ITEM = 0;
	private const SLOT_CREATE_ITEM = 1;

	/** @var \WeakMap<NetworkSession, CraftingTransaction> */
	private \WeakMap $crafting;

	public function __construct(
		private ProtocolStorage $storage,
		private CraftingManager $craftingManager
	){
		$this->crafting = new \WeakMap();
	}

	public function onDataPacketReceive(DataPacketReceiveEvent $event) : void{
		$packet = $event->getPacket();
		if(!$packet instanceof InventoryTransactionPacket || !$packet->trData instanceof NormalTransactionData){
			return;
		}
		$session = $event->getOrigin();
		$protocol = $this->storage->get($session);
		$player = $session->getPlayer();
		$manager = $session->getInvManager();
		if($protocol === null || $protocol < ProtocolVersion::CURRENT_PACKETS || $protocol >= ProtocolVersion::ITEM_STACK_REQUESTS || $player === null || $manager === null){
			return;
		}
		$event->cancel();
		if(!$player->spawned || !$player->isAlive()){
			return;
		}
		if($player->isSpectator()){
			$manager->requestSyncAll();
			return;
		}
		try{
			$this->handle($session, $protocol, $player, $manager, $packet->trData->getActions());
		}catch(TransactionCancelledException){
			unset($this->crafting[$session]);
			$manager->requestSyncAll();
		}catch(\RuntimeException $e){
			unset($this->crafting[$session]);
			$manager->requestSyncAll();
			$session->getLogger()->debug("Refused an inventory transaction: " . $e->getMessage());
		}
	}

	/**
	 * @param NetworkInventoryAction[] $networkActions
	 */
	private function handle(NetworkSession $session, int $protocol, Player $player, InventoryManager $manager, array $networkActions) : void{
		if(count($networkActions) > self::MAX_ACTIONS){
			throw new TransactionValidationException("Too many actions");
		}
		$actions = [];
		$isCrafting = $isFinal = false;
		foreach($networkActions as $networkAction){
			$isCrafting = $isCrafting || $this->isCraftingPart($networkAction);
			$isFinal = $isFinal || $this->isFinalCraftingPart($protocol, $networkAction);
			$action = $this->createAction($session, $player, $manager, $networkAction);
			if($action !== null){
				$actions[] = $action;
			}
		}

		$crafting = $this->crafting[$session] ?? null;
		if(!$isCrafting){
			if($crafting !== null){
				throw new TransactionValidationException("Crafting was not completed");
			}
			if(count($actions) > 0){
				$this->execute($player, $manager, new InventoryTransaction($player, $actions));
			}
			return;
		}

		$crafting ??= new CraftingTransaction($player, $this->craftingManager);
		foreach($actions as $action){
			$crafting->addAction($action);
		}
		if(!$isFinal){
			$this->crafting[$session] = $crafting; //crafting is sent in several packets
			return;
		}
		unset($this->crafting[$session]);
		$this->execute($player, $manager, $crafting);
	}

	private function execute(Player $player, InventoryManager $manager, InventoryTransaction $transaction) : void{
		$player->setUsingItem(false);
		$manager->addTransactionPredictedSlotChanges($transaction);
		try{
			$transaction->execute();
		}finally{
			$manager->syncMismatchedPredictedSlotChanges();
		}
	}

	private function isCraftingPart(NetworkInventoryAction $action) : bool{
		return $this->isCraftingOutput($action) || (
			$action->sourceType === NetworkInventoryAction::SOURCE_TODO
			&& ($action->windowId === self::WINDOW_CRAFTING_RESULT || $action->windowId === self::WINDOW_USE_INGREDIENT)
		);
	}

	private function isFinalCraftingPart(int $protocol, NetworkInventoryAction $action) : bool{
		if($protocol < ProtocolVersion::CRAFTING_IN_UI_SLOTS){
			return $action->sourceType === NetworkInventoryAction::SOURCE_TODO && $action->windowId === self::WINDOW_CRAFTING_RESULT;
		}
		return $this->isCraftingOutput($action)
			&& $action->oldItem->getItemStack()->getId() !== 0
			&& $action->newItem->getItemStack()->getId() === 0;
	}

	private function isCraftingOutput(NetworkInventoryAction $action) : bool{
		return $action->sourceType === NetworkInventoryAction::SOURCE_CONTAINER
			&& $action->windowId === ContainerIds::UI
			&& $action->inventorySlot === UIInventorySlotOffset::CREATED_ITEM_OUTPUT
			&& !$action->oldItem->getItemStack()->equals($action->newItem->getItemStack());
	}

	private function createAction(NetworkSession $session, Player $player, InventoryManager $manager, NetworkInventoryAction $action) : ?InventoryAction{
		if($action->oldItem->getItemStack()->equals($action->newItem->getItemStack())){
			return null;
		}
		$converter = $session->getTypeConverter();
		$old = $converter->netItemStackToCore($action->oldItem->getItemStack());
		$new = $converter->netItemStackToCore($action->newItem->getItemStack());
		$slot = $action->inventorySlot;

		switch($action->sourceType){
			case NetworkInventoryAction::SOURCE_CONTAINER:
				if($action->windowId === ContainerIds::UI && $slot === UIInventorySlotOffset::CREATED_ITEM_OUTPUT){
					return null;
				}
				$location = $manager->locateWindowAndSlot($action->windowId ?? ContainerIds::NONE, $slot);
				if($location === null){
					throw new TransactionValidationException("No open window $action->windowId with slot $slot");
				}
				return new SlotChangeAction($location[0], $location[1], $old, $new);
			case NetworkInventoryAction::SOURCE_WORLD:
				if($slot === self::SLOT_DROP_ITEM){
					return new DropItemAction($new);
				}
				break;
			case NetworkInventoryAction::SOURCE_CREATIVE:
				if($slot === self::SLOT_DELETE_ITEM){
					return new DestroyItemAction($new);
				}
				if($slot === self::SLOT_CREATE_ITEM){
					return new CreateItemAction($old);
				}
				break;
			case NetworkInventoryAction::SOURCE_TODO:
				switch($action->windowId){
					case self::WINDOW_CRAFTING_RESULT:
					case self::WINDOW_USE_INGREDIENT:
						return null;
					case self::WINDOW_ADD_INGREDIENT:
					case self::WINDOW_REMOVE_INGREDIENT:
					case self::WINDOW_DROP_CONTENTS:
						$window = $player->getCurrentWindow();
						$grid = $window instanceof CraftingTableInventory ? $window : $player->getCraftingGrid();
						if($action->windowId === self::WINDOW_DROP_CONTENTS && !($grid->slotExists($slot) && $grid->getItem($slot)->equalsExact($old))){
							$slot = $grid->first($old, true); //the oldest clients do not send the slot
						}
						if(!$grid->slotExists($slot)){
							throw new TransactionValidationException("No slot $slot in the crafting grid");
						}
						return new SlotChangeAction($grid, $slot, $old, $new);
				}
				break;
		}
		throw new TransactionValidationException("Unexpected action of type $action->sourceType in slot $slot");
	}
}
