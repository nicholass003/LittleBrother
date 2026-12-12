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

namespace Nicholass003\LittleBrother\Legacy\Session;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\AnimatePacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\ContainerClosePacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\CraftingEventPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\ContainerSetSlotPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\DropItemPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\InteractPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\PlayerActionPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\RemoveBlockPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\TextPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy\UseItemPacket;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Action\Chat;
use Nicholass003\LittleBrother\Legacy\Action\Crafting;
use Nicholass003\LittleBrother\Legacy\Action\Interaction;
use Nicholass003\LittleBrother\Legacy\Action\Movement;
use Nicholass003\LittleBrother\Legacy\Action\Transactions;
use Nicholass003\LittleBrother\Legacy\View\ContainerView;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\player\Player;
use pocketmine\Server;
use function in_array;
use function substr;

final class ClientPackets{
	private const ANIMATE_SWING = 1;
	private const ACTION_RELEASE_ITEM = 5;
	private const ACTION_RESPAWN = 7;
	//[0x8e][packet id] of the packets read from a spawned client
	private const READ = [
		"\x8e\x92", "\x8e\x93", "\x8e\x9d", "\x8e\xab", "\x8e\xb2", "\x8e\x9e",
		"\x8e\xaa", "\x8e\xa7", "\x8e\xb4", "\x8e\xb7", "\x8e\xa9", "\x8e\xb6", "\x8e\xbb"
	];

	public function __construct(
		private Server $server,
		private Outbound $outbound,
		private PacketDecoder $decoder,
		private Movement $movement,
		private Chat $chat,
		private Interaction $interaction,
		private Transactions $transactions,
		private ContainerView $containers,
		private Crafting $crafting,
		private bool $commands
	){}

	public function handle(int $sessionId, Connection $connection, NetworkSession $session, string $payload) : void{
		if(!in_array(substr($payload, 0, 2), self::READ, true)){
			return;
		}
		try{
			foreach($this->decoder->decode($payload) as $packet){
				$player = $session->getPlayer();
				if($player === null || !$connection->spawnConfirmed){
					return;
				}
				if(!$player->isAlive()){
					if($packet instanceof PlayerActionPacket && $packet->action === self::ACTION_RESPAWN){
						$connection->respawnRequested = true;
					}
					return;
				}
				$this->trace($packet);
				foreach($this->dispatch($connection, $player, $packet) as $reply){
					$this->outbound->send($sessionId, $reply);
				}
			}
		}catch(\Throwable $e){
			//a batch may hold packets without a codec, which must not end the session
			$this->server->getLogger()->debug(LoginHandler::LOG_PREFIX . "Ignored a packet from $connection->ip:$connection->port: " . $e->getMessage());
		}
	}

	/** @return Packet[] */
	private function dispatch(Connection $connection, Player $player, Packet $packet) : array{
		switch(true){
			case $packet instanceof MovePlayerPacket:
				$correction = $this->movement->move($connection, $player, $packet);
				return $correction === null ? [] : [$correction];
			case $packet instanceof PlayerActionPacket:
				if($packet->action === self::ACTION_RELEASE_ITEM){
					$this->interaction->release($connection, $player);
				}
				$this->movement->action($player, $packet);
				return [];
			case $packet instanceof AnimatePacket:
				if($packet->action === self::ANIMATE_SWING){
					$this->movement->swing($connection, $player);
				}
				return [];
			case $packet instanceof TextPacket:
				return $this->chat($connection, $player, $packet);
			case $packet instanceof InteractPacket:
				$this->interaction->attack($player, $packet);
				return [];
			case $packet instanceof RemoveBlockPacket:
				return $this->interaction->breakBlock($connection, $player, $packet);
			case $packet instanceof UseItemPacket:
				return $this->interaction->useItem($connection, $player, $packet);
			case $packet instanceof MobEquipmentPacket:
				$this->interaction->hold($connection, $player, $packet);
				return [];
			case $packet instanceof DropItemPacket:
				$this->interaction->drop($connection, $player, $packet);
				return [];
			case $packet instanceof ContainerClosePacket:
				$this->containers->close($connection, $player, $packet);
				return [];
			case $packet instanceof CraftingEventPacket:
				$this->crafting->craft($connection, $player, $packet);
				return [];
			case $packet instanceof ContainerSetSlotPacket:
				$this->transactions->propose($connection, $player, $packet);
				return [];
		}
		return [];
	}

	/** @return Packet[] */
	private function chat(Connection $connection, Player $player, TextPacket $packet) : array{
		$line = $this->chat->lineFromClient($packet);
		if($line === null || !$this->chat->allows($connection)){
			return [];
		}
		//a command runs with the permissions of a player nobody authenticated, which are the default ones
		if(!$this->commands && $this->chat->isCommand($line)){
			return [$this->chat->notice("Commands are not available with 0.14")];
		}
		$player->chat($line);
		return [];
	}

	private function trace(Packet $packet) : void{
		$item = fn(ItemStack $item) : string => $item->id . ":" . $item->count . ":" . $item->damage;
		$line = match(true){
			$packet instanceof ContainerSetSlotPacket => "ContainerSetSlot window=$packet->windowid slot=$packet->slot item=" . $item($packet->item),
			$packet instanceof MobEquipmentPacket => "MobEquipment slot=$packet->slot selected=$packet->selectedSlot item=" . $item($packet->item),
			$packet instanceof DropItemPacket => "DropItem type=$packet->type item=" . $item($packet->item),
			$packet instanceof UseItemPacket => "UseItem face=$packet->face at $packet->x,$packet->y,$packet->z item=" . $item($packet->item),
			$packet instanceof RemoveBlockPacket => "RemoveBlock at $packet->x,$packet->y,$packet->z",
			$packet instanceof ContainerClosePacket => "ContainerClose window=$packet->windowid",
			default => null
		};
		if($line !== null){
			$this->server->getLogger()->debug(LoginHandler::LOG_PREFIX . "Client sent " . $line);
		}
	}
}