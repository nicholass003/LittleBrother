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

namespace Nicholass003\LittleBrother\Protocol\Network;

use Nicholass003\LittleBrother\Protocol\SessionPreparer;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\EntityEventBroadcaster;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\PacketBroadcaster;
use pocketmine\network\mcpe\raklib\RakLibInterface;
use pocketmine\network\mcpe\raklib\RakLibServer;
use pocketmine\Server;
use raklib\utils\InternetAddress;
use function substr;

final class MultiVersionRakLibInterface extends RakLibInterface{
	private const GAME_PACKET_ID = "\xfe";

	private SessionPreparer $preparer;

	private function __construct(
		Server $server,
		InternetAddress $address,
		PacketBroadcaster $packetBroadcaster,
		EntityEventBroadcaster $entityEventBroadcaster,
		TypeConverter $typeConverter,
		SessionPreparer $preparer
	){
		parent::__construct($server, $address->getIp(), $address->getPort(), $address->getVersion() === 6, $packetBroadcaster, $entityEventBroadcaster, $typeConverter);
		$this->preparer = $preparer;
		$this->replaceThread();
	}

	public static function replace(RakLibInterface $original, SessionPreparer $preparer) : self{
		$get = static fn(string $name) : mixed => (new \ReflectionProperty(RakLibInterface::class, $name))->getValue($original);

		$server = $get("server");
		$notifierId = $get("sleeperNotifierId");
		$server->getTickSleeper()->removeNotifier($notifierId);

		$packetBroadcaster = $get("packetBroadcaster");
		$entityEventBroadcaster = $get("entityEventBroadcaster");
		$typeConverter = $get("typeConverter");

		return new self($server, $original->getBindAddress(), $packetBroadcaster, $entityEventBroadcaster, $typeConverter, $preparer);
	}

	private function replaceThread() : void{
		$threadProp = new \ReflectionProperty(RakLibInterface::class, "rakLib");
		$thread = $threadProp->getValue($this);
		$get = static fn(string $name) : mixed => (new \ReflectionProperty(RakLibServer::class, $name))->getValue($thread);

		$logger = $get("logger");
		$mainToThreadBuffer = $get("mainToThreadBuffer");
		$threadToMainBuffer = $get("threadToMainBuffer");
		$serverId = $get("serverId");
		$maxMtuSize = $get("maxMtuSize");
		$protocolVersion = $get("protocolVersion");
		$sleeperEntry = $get("sleeperEntry");

		$threadProp->setValue($this, new MultiVersionRakLibServer(
			$logger,
			$mainToThreadBuffer,
			$threadToMainBuffer,
			$this->getBindAddress(),
			$serverId,
			$maxMtuSize,
			$protocolVersion,
			$sleeperEntry
		));
	}

	public function onPacketReceive(int $sessionId, string $packet) : void{
		$session = $this->getSession($sessionId);
		if($session !== null && $packet !== "" && $packet[0] === self::GAME_PACKET_ID){
			$this->preparer->prepare($session, substr($packet, 1));
		}
		parent::onPacketReceive($sessionId, $packet);
	}

	private function getSession(int $sessionId) : ?NetworkSession{
		static $prop = null;
		$prop ??= new \ReflectionProperty(RakLibInterface::class, "sessions");

		return $prop->getValue($this)[$sessionId] ?? null;
	}
}
