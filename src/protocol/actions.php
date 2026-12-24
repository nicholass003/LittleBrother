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

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\PlayerActionPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemTransactionData;
use pocketmine\network\mcpe\protocol\types\PlayerAction;
use pocketmine\player\Player;

final class OlderClientActions implements Listener{

	public function __construct(
		private ProtocolStorage $storage
	){}

	public function onDataPacketReceive(DataPacketReceiveEvent $event) : void{
		$packet = $event->getPacket();
		if(!$packet instanceof PlayerActionPacket && !$packet instanceof InventoryTransactionPacket){
			return;
		}
		$session = $event->getOrigin();
		$protocol = $this->storage->get($session);
		$player = $session->getPlayer();
		if($protocol === null || $protocol >= ProtocolVersion::FLYING_INPUT || $player === null || !$player->isConnected()){
			return;
		}
		if($packet instanceof InventoryTransactionPacket){
			if($protocol < ProtocolVersion::BLOCK_ACTIONS && $packet->trData instanceof UseItemTransactionData && $packet->trData->getActionType() === UseItemTransactionData::ACTION_BREAK_BLOCK){
				$this->breakBlock($session, $player, $packet->trData); //the packet is not cancelled, its predictions are checked afterwards
			}
			return;
		}
		if($packet->action === PlayerAction::JUMP && $protocol < ProtocolVersion::JUMP_INPUT){
			$player->jump();
			$event->cancel();
			return;
		}

		$accepted = match($packet->action){
			PlayerAction::START_SPRINT => $player->toggleSprint(true),
			PlayerAction::STOP_SPRINT => $player->toggleSprint(false),
			PlayerAction::START_SNEAK => $player->toggleSneak(true),
			PlayerAction::STOP_SNEAK => $player->toggleSneak(false, false),
			PlayerAction::START_SWIMMING => $player->toggleSwim(true),
			PlayerAction::STOP_SWIMMING => $player->toggleSwim(false),
			PlayerAction::START_GLIDE => $player->toggleGlide(true),
			PlayerAction::STOP_GLIDE => $player->toggleGlide(false),
			PlayerAction::START_FLYING => $player->toggleFlight(true),
			PlayerAction::STOP_FLYING => $player->toggleFlight(false),
			default => null
		};
		if($accepted === null){
			return;
		}
		$event->cancel();
		if(!$accepted){
			$player->sendData([$player]);
			$session->syncAbilities($player);
		}
	}

	private function breakBlock(NetworkSession $session, Player $player, UseItemTransactionData $data) : void{
		$player->selectHotbarSlot($data->getHotbarSlot());
		$block = $data->getBlockPosition();
		$position = new Vector3($block->getX(), $block->getY(), $block->getZ());
		if($player->breakBlock($position)){
			return;
		}
		foreach($player->getWorld()->createBlockUpdatePackets([$position, ...$position->sidesArray()]) as $update){
			$session->sendDataPacket($update);
		}
	}
}
