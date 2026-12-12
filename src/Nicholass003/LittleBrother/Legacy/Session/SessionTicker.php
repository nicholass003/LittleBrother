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

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Legacy\Action\Movement;
use Nicholass003\LittleBrother\Legacy\Action\Transactions;
use Nicholass003\LittleBrother\Legacy\View\ChunkView;
use Nicholass003\LittleBrother\Legacy\View\HealthView;
use Nicholass003\LittleBrother\Legacy\View\JoinSequence;
use Nicholass003\LittleBrother\Legacy\View\View;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\handler\PreSpawnPacketHandler;
use pocketmine\network\mcpe\handler\SpawnResponsePacketHandler;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\RequestChunkRadiusPacket;
use pocketmine\network\mcpe\protocol\ServerboundPacket;
use pocketmine\network\mcpe\protocol\SetLocalPlayerAsInitializedPacket;
use pocketmine\player\Player;
use pocketmine\Server;
use function microtime;

final class SessionTicker{
	/** @param View[] $views what the client is told about each tick, in order */
	public function __construct(
		private Server $server,
		private Outbound $outbound,
		private JoinSequence $join,
		private Movement $movement,
		private HealthView $health,
		private Transactions $transactions,
		private array $views
	){}

	public function tick(int $sessionId, Connection $connection, NetworkSession $session) : void{
		try{
			foreach($connection->pendingReceipts as $receipt){
				$session->handleAckReceipt($receipt);
			}
			$connection->pendingReceipts = [];

			$handler = $session->getHandler();
			$player = $session->getPlayer();
			if(!$connection->chunkRadiusRequested && $handler instanceof PreSpawnPacketHandler){
				$connection->chunkRadiusRequested = true;
				$this->inject($session, RequestChunkRadiusPacket::create(ChunkView::RADIUS, ChunkView::RADIUS));
			}elseif(!$connection->spawnConfirmed && $handler instanceof SpawnResponsePacketHandler && $player !== null){
				$this->spawn($sessionId, $connection, $session, $player);
			}elseif($connection->spawnConfirmed && $player !== null){
				$this->update($sessionId, $connection, $player);
			}
		}catch(\Throwable $e){
			$this->server->getLogger()->logException($e);
			$session->disconnect("Legacy session failed");
		}
	}

	//the chunks around the player are loaded by now, so the client can be given the world
	private function spawn(int $sessionId, Connection $connection, NetworkSession $session, Player $player) : void{
		$connection->join ??= $this->join->packets($connection, $player);
		if(!$this->sendSome($sessionId, $connection->join)){
			return;
		}
		$connection->join = null;
		$connection->spawnConfirmed = true;
		$this->inject($session, SetLocalPlayerAsInitializedPacket::create($player->getId()));
		$location = $player->getLocation();
		$this->outbound->send($sessionId, $this->movement->force($connection, $player->getOffsetPosition($location), $location->yaw, $location->pitch));
		$this->server->getLogger()->info(LoginHandler::LOG_PREFIX . $player->getName() . " spawned");
	}

	private function update(int $sessionId, Connection $connection, Player $player) : void{
		$connection->swung = false;
		$this->sendAll($sessionId, $this->health->update($connection, $player));
		if(!$player->isAlive()){
			$this->sendAll($sessionId, $this->health->respawn($connection, $player));
			return;
		}
		$this->transactions->expire($connection);
		foreach($this->views as $view){
			$this->sendAll($sessionId, $view->update($connection, $player));
		}
	}

	/** @param Packet[] $packets */
	private function sendAll(int $sessionId, array $packets) : void{
		foreach($packets as $packet){
			$this->outbound->send($sessionId, $packet);
		}
	}

	//building a chunk takes milliseconds, so the world is sent over several ticks
	private function sendSome(int $sessionId, \Generator $packets) : bool{
		$deadline = microtime(true) + ChunkView::TIME_PER_TICK;
		while($packets->valid()){
			$this->outbound->send($sessionId, $packets->current());
			$packets->next();
			if(microtime(true) >= $deadline){
				break;
			}
		}
		return !$packets->valid();
	}

	private function inject(NetworkSession $session, DataPacket&ServerboundPacket $packet) : void{
		$writer = new ByteBufferWriter();
		$packet->encode($writer);
		$session->handleDataPacket($packet, $writer->getData());
	}
}