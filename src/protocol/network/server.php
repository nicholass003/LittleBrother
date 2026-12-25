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

use raklib\server\ProtocolAcceptor;
use raklib\server\Server;
use raklib\server\ServerEventListener;
use raklib\server\ServerEventSource;
use raklib\server\ServerSession;
use raklib\server\ServerSocket;
use raklib\utils\ExceptionTraceCleaner;
use raklib\utils\InternetAddress;
use function array_key_first;
use function count;
use function in_array;

final class MultiVersionServer extends Server{
	public const OLDEST_VERSIONS = [8, 7];

	private const MAX_PENDING = 1024;

	/** @var array<string, true> */
	private array $oldestVersionAddresses = [];

	public function __construct(
		int $serverId,
		\Logger $logger,
		ServerSocket $socket,
		int $maxMtuSize,
		ProtocolAcceptor $protocolAcceptor,
		ServerEventSource $eventSource,
		ServerEventListener $eventListener,
		ExceptionTraceCleaner $traceCleaner,
		private int $maxSplitParts
	){
		parent::__construct($serverId, $logger, $socket, $maxMtuSize, $protocolAcceptor, $eventSource, $eventListener, $traceCleaner, recvMaxSplitParts: $maxSplitParts);
		$this->unconnectedMessageHandler = new MultiVersionMessageHandler($this, $protocolAcceptor);
	}

	public function setVersion(InternetAddress $address, int $version) : void{
		unset($this->oldestVersionAddresses[$address->toString()]);
		if(!in_array($version, self::OLDEST_VERSIONS, true)){
			return;
		}
		if(count($this->oldestVersionAddresses) >= self::MAX_PENDING){ //addresses can be spoofed
			unset($this->oldestVersionAddresses[array_key_first($this->oldestVersionAddresses)]);
		}
		$this->oldestVersionAddresses[$address->toString()] = true;
	}

	public function createSession(InternetAddress $address, int $clientId, int $mtuSize) : ServerSession{
		$session = parent::createSession($address, $clientId, $mtuSize);
		if(!isset($this->oldestVersionAddresses[$address->toString()])){
			return $session;
		}
		unset($this->oldestVersionAddresses[$address->toString()]);
		$id = $session->getInternalId();
		return $this->sessions[$id] = $this->sessionsByAddress[$address->toString()] = new OldestVersionSession($this, $this->logger, clone $address, $clientId, $mtuSize, $id, $this->maxSplitParts);
	}
}
