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

namespace Nicholass003\LittleBrother\Legacy\Network;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Axiom;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Codec\LegacyFraming;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Legacy\DisconnectPacket;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Legacy\LoginPacket;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Version\ProtocolVersion;
use Nicholass003\LittleBrother\Legacy\Action\Chat;
use Nicholass003\LittleBrother\Legacy\Action\Crafting;
use Nicholass003\LittleBrother\Legacy\Action\Interaction;
use Nicholass003\LittleBrother\Legacy\Action\Movement;
use Nicholass003\LittleBrother\Legacy\Action\Transactions;
use Nicholass003\LittleBrother\Legacy\Session\ClientPackets;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\Session\LoginHandler;
use Nicholass003\LittleBrother\Legacy\Session\LoginPolicy;
use Nicholass003\LittleBrother\Legacy\Session\Outbound;
use Nicholass003\LittleBrother\Legacy\Session\PacketDecoder;
use Nicholass003\LittleBrother\Legacy\Session\ServerPackets;
use Nicholass003\LittleBrother\Legacy\Session\SessionTicker;
use Nicholass003\LittleBrother\Legacy\View\BlockView;
use Nicholass003\LittleBrother\Legacy\View\ChunkView;
use Nicholass003\LittleBrother\Legacy\View\ContainerView;
use Nicholass003\LittleBrother\Legacy\View\DropView;
use Nicholass003\LittleBrother\Legacy\View\HealthView;
use Nicholass003\LittleBrother\Legacy\View\InventoryView;
use Nicholass003\LittleBrother\Legacy\View\JoinSequence;
use Nicholass003\LittleBrother\Legacy\View\MobView;
use Nicholass003\LittleBrother\Legacy\View\PlayerView;
use Nicholass003\LittleBrother\Legacy\World\BlockMapper;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use Nicholass003\LittleBrother\Legacy\World\RecipeBook;
use Nicholass003\LittleBrother\Legacy\World\TerrainSerializer;
use pmmp\thread\ThreadSafeArray;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\EntityEventBroadcaster;
use pocketmine\network\mcpe\PacketBroadcaster;
use pocketmine\network\mcpe\raklib\PthreadsChannelReader;
use pocketmine\network\mcpe\raklib\PthreadsChannelWriter;
use pocketmine\network\NetworkInterface;
use pocketmine\Server;
use pocketmine\thread\ThreadCrashException;
use raklib\generic\SocketException;
use raklib\protocol\EncapsulatedPacket;
use raklib\protocol\PacketReliability;
use raklib\server\ipc\RakLibToUserThreadMessageReceiver;
use raklib\server\ipc\UserToRakLibThreadMessageSender;
use raklib\server\ServerEventListener;
use raklib\server\ServerSocket;
use raklib\utils\InternetAddress;
use function addcslashes;
use function implode;
use function mt_rand;
use function rtrim;
use const PHP_INT_MAX;

final class LegacyNetworkInterface implements NetworkInterface, ServerEventListener, Outbound{
	private const LOG_PREFIX = LoginHandler::LOG_PREFIX;
	private const MAX_MTU_SIZE = 1464;
	private const RAKNET_PROTOCOL = 7;
	private const ADVERTISED_VERSION = "0.14.0";

	private LegacyRakLibServer $rakLib;
	private UserToRakLibThreadMessageSender $sender;
	private RakLibToUserThreadMessageReceiver $receiver;
	private int $sleeperNotifierId;
	private bool $threadStarted = false;
	private bool $running = false;

	/** @var array<int, Connection> by RakNet session ID */
	private array $connections = [];

	private PacketDecoder $decoder;
	private LoginHandler $login;
	private ClientPackets $client;
	private ServerPackets $server;
	private SessionTicker $ticker;

	public function __construct(
		private Server $minecraft,
		private InternetAddress $address,
		LoginPolicy $policy,
		PacketBroadcaster $packetBroadcaster,
		EntityEventBroadcaster $entityEventBroadcaster,
		TypeConverter $typeConverter,
		bool $commands
	){
		$blocks = new BlockMapper();
		$items = new ItemMapper($blocks);
		$chat = new Chat($minecraft);
		$movement = new Movement();
		$transactions = new Transactions($items);
		$containers = new ContainerView($items);
		$inventory = new InventoryView($items);
		$blockView = new BlockView($blocks);
		$chunks = new ChunkView(new TerrainSerializer($blocks));
		$recipes = new RecipeBook($items, $minecraft->getCraftingManager());

		$this->decoder = new PacketDecoder();
		$this->login = new LoginHandler(
			$minecraft,
			$policy,
			$this,
			$packetBroadcaster,
			$entityEventBroadcaster,
			$typeConverter,
			fn(int $sessionId) => new LegacyPacketSender($this, $sessionId)
		);
		$this->client = new ClientPackets($minecraft, $this, $this->decoder, $movement, $chat, new Interaction($blockView), $transactions, $containers, new Crafting($recipes, $items), $commands);
		$this->server = new ServerPackets($minecraft, $this, $chat, $movement);
		$this->ticker = new SessionTicker(
			$minecraft,
			$this,
			new JoinSequence($chunks, $inventory, $recipes),
			$movement,
			new HealthView(),
			$transactions,
			[$chunks, new PlayerView($items), $blockView, new DropView($items), new MobView(), $containers, $inventory]
		);

		$sleeperEntry = $minecraft->getTickSleeper()->addNotifier(function() : void{
			while($this->receiver->handle($this));
		});
		$this->sleeperNotifierId = $sleeperEntry->getNotifierId();

		/** @phpstan-var ThreadSafeArray<int, string> $mainToThreadBuffer */
		$mainToThreadBuffer = new ThreadSafeArray();
		/** @phpstan-var ThreadSafeArray<int, string> $threadToMainBuffer */
		$threadToMainBuffer = new ThreadSafeArray();

		$this->rakLib = new LegacyRakLibServer(
			$minecraft->getLogger(),
			$mainToThreadBuffer,
			$threadToMainBuffer,
			$address,
			mt_rand(0, PHP_INT_MAX),
			self::MAX_MTU_SIZE,
			self::RAKNET_PROTOCOL,
			$sleeperEntry
		);
		$this->receiver = new RakLibToUserThreadMessageReceiver(new PthreadsChannelReader($threadToMainBuffer));
		$this->sender = new UserToRakLibThreadMessageSender(new PthreadsChannelWriter($mainToThreadBuffer));
	}

	//a failure is only logged, legacy support is optional and must not keep the server from starting
	public function start() : void{
		try{
			//checked first, a thread that fails to bind dumps its crash as CRITICAL
			(new ServerSocket($this->address))->close();
			$this->threadStarted = true;
			$this->rakLib->startAndWait();
		}catch(SocketException | ThreadCrashException $e){
			$this->minecraft->getLogger()->error(self::LOG_PREFIX . "Not listening on " . $this->address->toString() . ": " . $e->getMessage());
			return;
		}
		$this->running = true;
		$this->minecraft->getLogger()->info(self::LOG_PREFIX . "Listening for 0.14 clients on " . $this->address->toString());
		$this->minecraft->getLogger()->warning(self::LOG_PREFIX . "These clients are not authenticated. This is experimental, do not expose the port to the internet.");
	}

	public function setName(string $name) : void{
		if(!$this->running){
			return;
		}
		$info = $this->minecraft->getQueryInformation();
		$this->sender->setName(implode(";", [
			"MCPE",
			rtrim(addcslashes($name, ";"), '\\'),
			ProtocolVersion::v45->value,
			self::ADVERTISED_VERSION,
			$info->getPlayerCount(),
			$info->getMaxPlayerCount()
		]));
	}

	public function tick() : void{
		if(!$this->running){
			return;
		}
		if(!$this->rakLib->isRunning()){
			$this->running = false;
			$this->minecraft->getLogger()->error(self::LOG_PREFIX . "The RakLib thread stopped: " . ($this->rakLib->getCrashInfo()?->getMessage() ?? "unknown reason"));
			foreach($this->connections as $connection){
				$connection->session?->onClientDisconnect("Legacy network stopped");
			}
			$this->connections = [];
			return;
		}
		foreach($this->connections as $sessionId => $connection){
			if($connection->session !== null){
				$this->ticker->tick($sessionId, $connection, $connection->session);
			}
		}
	}

	public function shutdown() : void{
		$this->running = false;
		$this->connections = [];
		$this->minecraft->getTickSleeper()->removeNotifier($this->sleeperNotifierId);
		if($this->threadStarted){
			$this->rakLib->quit();
		}
	}

	public function onClientConnect(int $sessionId, string $address, int $port, int $clientID) : void{
		$this->connections[$sessionId] = new Connection($address, $port);
		$this->minecraft->getLogger()->debug(self::LOG_PREFIX . "Connection from $address:$port");
	}

	public function onClientDisconnect(int $sessionId, int $reason) : void{
		$connection = $this->connections[$sessionId] ?? null;
		unset($this->connections[$sessionId]);
		$connection?->watcher?->release();
		$connection?->session?->onClientDisconnect("Client disconnected");
	}

	public function onPacketReceive(int $sessionId, string $packet) : void{
		$connection = $this->connections[$sessionId] ?? null;
		if($connection === null){
			return;
		}
		if($connection->session !== null){
			$this->client->handle($sessionId, $connection, $connection->session, $packet);
			return;
		}
		try{
			foreach($this->decoder->decode($packet) as $decoded){
				if($decoded instanceof LoginPacket){
					$this->login->handle($sessionId, $connection, $decoded);
					return;
				}
			}
		}catch(\Throwable $e){
			//untrusted input must never take the server down
			$this->minecraft->getLogger()->debug(self::LOG_PREFIX . "Bad packet from $connection->ip:$connection->port: " . $e->getMessage());
			$this->disconnect($sessionId, "Invalid login");
		}
	}

	public function forwardToClient(int $sessionId, string $payload) : void{
		$connection = $this->connections[$sessionId] ?? null;
		if($connection !== null){
			$this->server->forward($sessionId, $connection, $payload);
		}
	}

	public function queueReceipt(int $sessionId, int $receiptId) : void{
		//the session is sending right now, so the receipt is answered on the next tick
		if(isset($this->connections[$sessionId])){
			$this->connections[$sessionId]->pendingReceipts[] = $receiptId;
		}
	}

	public function send(int $sessionId, Packet $packet) : void{
		$encapsulated = new EncapsulatedPacket();
		$encapsulated->reliability = PacketReliability::RELIABLE_ORDERED;
		$encapsulated->orderChannel = 0;
		$encapsulated->buffer = LegacyFraming::encode($packet, Axiom::for(ProtocolVersion::v45->value));
		$this->sender->sendEncapsulated($sessionId, $encapsulated, true);
	}

	public function disconnect(int $sessionId, string $message) : void{
		$packet = new DisconnectPacket();
		$packet->message = $message;
		$this->reject($sessionId, $packet);
	}

	public function reject(int $sessionId, Packet $reply) : void{
		if(!isset($this->connections[$sessionId])){
			return;
		}
		unset($this->connections[$sessionId]);
		$this->send($sessionId, $reply);
		$this->sender->closeSession($sessionId);
	}

	public function onRawPacketReceive(string $address, int $port, string $payload) : void{}

	public function onPacketAck(int $sessionId, int $identifierACK) : void{}

	public function onBandwidthStatsUpdate(int $bytesSentDiff, int $bytesReceivedDiff) : void{}

	public function onPingMeasure(int $sessionId, int $pingMS) : void{}
}