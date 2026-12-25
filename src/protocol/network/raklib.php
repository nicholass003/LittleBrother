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

use pocketmine\network\mcpe\raklib\PthreadsChannelReader;
use pocketmine\network\mcpe\raklib\RakLibServer;
use pocketmine\network\mcpe\raklib\SnoozeAwarePthreadsChannelWriter;
use raklib\server\ipc\RakLibToUserThreadMessageSender;
use raklib\server\ipc\UserToRakLibThreadMessageReceiver;
use raklib\server\ServerSocket;
use raklib\utils\ExceptionTraceCleaner;
use function gc_disable;
use function ini_set;

final class MultiVersionRakLibServer extends RakLibServer{
	private const OLDER_RAKNET_VERSIONS = [10, 9, ...MultiVersionServer::OLDEST_VERSIONS];
	private const MAX_SPLIT_PARTS = 512;

	protected function onRun() : void{
		gc_disable();

		ini_set("display_errors", '1');
		ini_set("display_startup_errors", '1');
		\GlobalLogger::set($this->logger);

		$manager = new MultiVersionServer(
			$this->serverId,
			$this->logger,
			new ServerSocket($this->address->deserialize()),
			$this->maxMtuSize,
			new MultiProtocolAcceptor($this->protocolVersion, self::OLDER_RAKNET_VERSIONS),
			new UserToRakLibThreadMessageReceiver(new PthreadsChannelReader($this->mainToThreadBuffer)),
			new RakLibToUserThreadMessageSender(new SnoozeAwarePthreadsChannelWriter($this->threadToMainBuffer, $this->sleeperEntry->createNotifier())),
			new ExceptionTraceCleaner($this->mainPath),
			maxSplitParts: self::MAX_SPLIT_PARTS
		);
		$this->synchronized(function() : void{
			$this->ready = true;
			$this->notify();
		});
		while(!$this->isKilled){
			$manager->tickProcessor();
		}
		$manager->waitShutdown();
	}
}
