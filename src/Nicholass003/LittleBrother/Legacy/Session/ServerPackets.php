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

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Legacy\AnimatePacket;
use Nicholass003\LittleBrother\Legacy\Action\Chat;
use Nicholass003\LittleBrother\Legacy\Action\Movement;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\compression\ZlibCompressor;
use pocketmine\network\mcpe\protocol\ActorEventPacket;
use pocketmine\network\mcpe\protocol\AnimatePacket as ServerAnimatePacket;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\MovePlayerPacket as ServerMovePlayerPacket;
use pocketmine\network\mcpe\protocol\PacketPool;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\PacketBatch;
use pocketmine\network\mcpe\protocol\TextPacket as ServerTextPacket;
use pocketmine\network\mcpe\protocol\types\ActorEvent;
use pocketmine\Server;
use function in_array;
use function substr;

final class ServerPackets{
	private const ANIMATE_SWING = 1;
	private const COMPRESSED_PREFIX = "\x00";
	private const TRANSLATED = [
		ProtocolInfo::TEXT_PACKET,
		ProtocolInfo::MOVE_PLAYER_PACKET,
		ProtocolInfo::ANIMATE_PACKET,
		ProtocolInfo::ACTOR_EVENT_PACKET
	];

	public function __construct(
		private Server $server,
		private Outbound $outbound,
		private Chat $chat,
		private Movement $movement
	){}

	public function forward(int $sessionId, Connection $connection, string $payload) : void{
		//called while the server is sending, nothing may be thrown into it
		try{
			foreach($this->read($payload) as $packet){
				$this->translate($sessionId, $connection, $packet);
			}
		}catch(\Throwable $e){
			$this->server->getLogger()->debug(LoginHandler::LOG_PREFIX . "Could not translate a packet of the server: " . $e->getMessage());
		}
	}

	private function translate(int $sessionId, Connection $connection, DataPacket $packet) : void{
		if($packet instanceof ServerTextPacket){
			$message = $this->chat->fromServer($packet);
			if($message !== null){
				$this->outbound->send($sessionId, $message);
			}
		}elseif($packet instanceof ServerMovePlayerPacket){
			//the server only tells a player about its own position when it moved it
			$player = $connection->session?->getPlayer();
			if($connection->spawnConfirmed && $player !== null && $packet->actorRuntimeId === $player->getId()){
				$this->outbound->send($sessionId, $this->movement->force($connection, $packet->position, $packet->yaw, $packet->pitch));
			}
		}elseif($packet instanceof ServerAnimatePacket){
			if($packet->action === ServerAnimatePacket::ACTION_SWING_ARM){
				$this->swing($sessionId, $connection, $packet->actorRuntimeId);
			}
		}elseif($packet instanceof ActorEventPacket){
			if($packet->eventId === ActorEvent::ARM_SWING){
				$this->swing($sessionId, $connection, $packet->actorRuntimeId);
			}
		}
	}

	private function swing(int $sessionId, Connection $connection, int $entityId) : void{
		if(isset($connection->visiblePlayers[$entityId])){
			$swing = new AnimatePacket();
			$swing->action = self::ANIMATE_SWING;
			$swing->eid = $entityId;
			$this->outbound->send($sessionId, $swing);
		}
	}

	/** @return \Generator<int, DataPacket> */
	private function read(string $payload) : \Generator{
		if($payload === ""){
			return;
		}
		if($payload[0] === self::COMPRESSED_PREFIX){
			$payload = ZlibCompressor::getInstance()->decompress(substr($payload, 1));
		}
		foreach(PacketBatch::decodeRaw(new ByteBufferReader($payload)) as $buffer){
			if(!in_array(VarInt::unpackUnsignedInt($buffer) & DataPacket::PID_MASK, self::TRANSLATED, true)){
				continue;
			}
			$packet = PacketPool::getInstance()->getPacket($buffer);
			if($packet instanceof DataPacket){
				$packet->decode(new ByteBufferReader($buffer));
				yield $packet;
			}
		}
	}
}