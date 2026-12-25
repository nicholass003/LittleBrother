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

use Nicholass003\LittleBrother\Protocol\ProtocolStorage;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\crafting\CraftingManager;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\handler\ResourcePacksPacketHandler;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\ContainerClosePacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\MobEquipmentPacket;
use pocketmine\network\mcpe\protocol\ResourcePackClientResponsePacket;
use pocketmine\network\mcpe\protocol\ResourcePacksInfoPacket;
use pocketmine\network\mcpe\protocol\types\inventory\NormalTransactionData;
use pocketmine\network\mcpe\protocol\types\ResourcePackClientResponseStatus;
use pocketmine\player\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\scheduler\TaskScheduler;

final class TransitionListener implements Listener{
	private const UNKNOWN_ITEMS_TICKS = 40;

	/** @var \WeakMap<NetworkSession, ClaimedInventory> */
	private \WeakMap $inventories;

	private RecipeIndex $recipes;

	public function __construct(
		private ProtocolStorage $storage,
		private TaskScheduler $scheduler,
		CraftingManager $craftingManager
	){
		$this->inventories = new \WeakMap();
		$this->recipes = new RecipeIndex($craftingManager);
	}

	private function isResponsible(NetworkSession $session) : bool{
		return ($this->storage->get($session) ?? ProtocolVersion::CURRENT_PACKETS) < ProtocolVersion::CURRENT_PACKETS;
	}

	public function onDataPacketReceive(DataPacketReceiveEvent $event) : void{
		$packet = $event->getPacket();
		if(!$packet instanceof InventoryTransactionPacket && !$packet instanceof MobEquipmentPacket){
			return;
		}
		$session = $event->getOrigin();
		$player = $session->getPlayer();
		$inventory = $player !== null && $this->isResponsible($session) ? $this->getInventory($session, $player) : null;
		if($player === null || $inventory === null){
			return;
		}
		$isChange = $packet instanceof InventoryTransactionPacket && $packet->trData instanceof NormalTransactionData;
		if($isChange){
			$event->cancel();
		}
		if(!$player->spawned || !$player->isAlive()){
			return;
		}
		if($player->isSpectator()){
			if($isChange){
				$inventory->reset();
			}
			return;
		}
		try{
			if($packet instanceof MobEquipmentPacket){
				$inventory->equip($packet->hotbarSlot, $packet->inventorySlot, $session->getTypeConverter()->netItemStackToCore($packet->item->getItemStack()));
			}elseif($packet->trData instanceof NormalTransactionData){
				foreach($packet->trData->getActions() as $action){
					$inventory->handle($action);
				}
				$this->watch($session, $inventory);
			}elseif($inventory->hasClaims()){
				$inventory->reset(); //the inventory is closed, the missing items did not come back
			}
		}catch(\RuntimeException $e){
			$inventory->reset();
			$session->getLogger()->debug("Refused an inventory change: " . $e->getMessage());
		}
	}

	private function getInventory(NetworkSession $session, Player $player) : ?ClaimedInventory{
		$manager = $session->getInvManager();
		return $manager !== null ? $this->inventories[$session] ??= new ClaimedInventory($session, $player, $manager, $this->recipes) : null;
	}

	private function watch(NetworkSession $session, ClaimedInventory $inventory) : void{
		if(!$inventory->hasUnknownItems()){
			return;
		}
		$changes = $inventory->getChanges();
		$this->scheduler->scheduleDelayedTask(new ClosureTask(static function() use ($session, $inventory, $changes) : void{
			if($session->isConnected() && $inventory->getChanges() === $changes && $inventory->hasUnknownItems()){
				$inventory->reset();
			}
		}), self::UNKNOWN_ITEMS_TICKS);
	}

	/**
	 * @priority MONITOR
	 * @handleCancelled
	 */
	public function onDataPacketSend(DataPacketSendEvent $event) : void{
		foreach($event->getPackets() as $packet){
			if($packet instanceof ResourcePacksInfoPacket){
				$respond = $this->skipResourcePacks(...);
				$firstProtocolWithout = ProtocolVersion::RESOURCE_PACKS;
			}elseif($packet instanceof ContainerClosePacket && $packet->server){
				$respond = static fn(NetworkSession $session) => $session->getHandler()?->handleContainerClose(ContainerClosePacket::create($packet->windowId, $packet->windowType, false));
				$firstProtocolWithout = ProtocolVersion::CURRENT_PACKETS;
			}else{
				continue;
			}
			foreach($event->getTargets() as $session){
				$protocol = $this->storage->get($session);
				if($protocol !== null && $protocol < $firstProtocolWithout){
					$this->scheduler->scheduleDelayedTask(new ClosureTask(static function() use ($session, $respond) : void{
						if($session->isConnected()){
							$respond($session);
						}
					}), 1);
				}
			}
		}
	}

	private function skipResourcePacks(NetworkSession $session) : void{
		foreach([ResourcePackClientResponseStatus::HAVE_ALL_PACKS, ResourcePackClientResponseStatus::COMPLETED] as $status){
			$handler = $session->getHandler();
			if($handler instanceof ResourcePacksPacketHandler){
				$handler->handleResourcePackClientResponse(ResourcePackClientResponsePacket::create($status, []));
			}
		}
	}
}
