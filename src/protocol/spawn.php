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
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\handler\SpawnResponsePacketHandler;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\PlayStatusPacket;
use pocketmine\network\mcpe\protocol\SetLocalPlayerAsInitializedPacket;
use pocketmine\scheduler\ClosureTask;
use pocketmine\scheduler\TaskScheduler;

//the oldest clients do not tell the server that they have spawned
final class OlderClientSpawn implements Listener{

	public function __construct(
		private ProtocolStorage $storage,
		private TaskScheduler $scheduler
	){}

	/**
	 * @priority MONITOR
	 * @handleCancelled
	 */
	public function onDataPacketSend(DataPacketSendEvent $event) : void{
		foreach($event->getPackets() as $packet){
			if(!$packet instanceof PlayStatusPacket || $packet->status !== PlayStatusPacket::PLAYER_SPAWN){
				continue;
			}
			foreach($event->getTargets() as $session){
				$protocol = $this->storage->get($session);
				if($protocol !== null && $protocol < ProtocolVersion::SPAWN_RESPONSE){
					$this->scheduler->scheduleDelayedTask(new ClosureTask(fn() => $this->respond($session)), 1);
				}
			}
		}
	}

	private function respond(NetworkSession $session) : void{
		$handler = $session->getHandler();
		if($handler instanceof SpawnResponsePacketHandler && $session->isConnected()){
			$handler->handleSetLocalPlayerAsInitialized(SetLocalPlayerAsInitializedPacket::create($session->getPlayer()?->getId() ?? 0));
		}
	}
}
