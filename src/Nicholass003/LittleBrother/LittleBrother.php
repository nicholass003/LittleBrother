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

namespace Nicholass003\LittleBrother;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\bStats\PocketmineMp\Metrics;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\CortexPE\Commando\PacketHooker;
use Nicholass003\LittleBrother\Auth\Xbox\XboxCodeLogin;
use Nicholass003\LittleBrother\Command\ProtocolCommand;
use Nicholass003\LittleBrother\Convert\BedrockDataManager;
use Nicholass003\LittleBrother\Convert\BiomeTranslator;
use Nicholass003\LittleBrother\Convert\Block\ChunkTranslator;
use Nicholass003\LittleBrother\Convert\Block\RuntimeBlockMapper;
use Nicholass003\LittleBrother\Convert\Item\ItemRuntimeIdMapper;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Legacy\Network\LegacyNetworkInterface;
use Nicholass003\LittleBrother\Legacy\Network\LegacyTransport;
use Nicholass003\LittleBrother\Protocol\OlderClientActions;
use Nicholass003\LittleBrother\Protocol\OlderClientSpawn;
use Nicholass003\LittleBrother\Protocol\OlderClientTransactions;
use Nicholass003\LittleBrother\Protocol\ProtocolStorage;
use Nicholass003\LittleBrother\Protocol\SessionPreparer;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionListener;
use Nicholass003\LittleBrother\Protocol\Transition\TransitionTranslator;
use Nicholass003\LittleBrother\Protocol\Translator\PacketBatchTranslator;
use Nicholass003\LittleBrother\Protocol\Translator\PacketTranslator;
use Nicholass003\LittleBrother\Utils\Debugger;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use raklib\utils\InternetAddress;
use Ramsey\Uuid\Uuid;
use function array_filter;
use function array_values;
use function dirname;
use function filter_var;
use function is_array;
use function is_bool;
use function is_int;
use function is_string;
use const FILTER_FLAG_IPV4;
use const FILTER_VALIDATE_IP;

class LittleBrother extends PluginBase{
	use SingletonTrait;

	public const IS_DEVELOPMENT = false;

	private ProtocolStorage $protocolStorage;
	private PacketTranslator $translator;
	private ChunkTranslator $chunkTranslator;
	private BedrockDataManager $bedrockDataManager;
	private ItemRuntimeIdMapper $itemRuntimeIdMapper;
	private ItemTableManager $itemTableManager;
	private BiomeTranslator $biomeTranslator;
	private PacketBatchTranslator $packetBatchTranslator;
	private RuntimeBlockMapper $runtimeBlockMapper;
	private SessionPreparer $sessionPreparer;
	private ?XboxCodeLogin $xboxCodeLogin = null;

	public bool $isDebugEnabled = false;
	public bool $isLogEnabled = false;

	protected function onLoad() : void{
		Debugger::clear();
		$this->saveDefaultConfig();
	}

	protected function onEnable() : void{
		self::setInstance($this);
		$this->registerCommands();

		$this->isDebugEnabled = $this->getConfig()->get('enable-debug', false);
		$this->isLogEnabled = $this->getConfig()->get('enable-log', false);

		$this->bedrockDataManager = new BedrockDataManager(
			dirname(__DIR__, 3) . '/resources/data/'
		);

		$this->runtimeBlockMapper = new RuntimeBlockMapper(
			$this->bedrockDataManager,
			$this->getServer()->getAsyncPool(),
			$this->getDataFolder() . "cache/blocks"
		);

		$this->itemRuntimeIdMapper = new ItemRuntimeIdMapper(
			$this->bedrockDataManager
		);

		$this->itemTableManager = new ItemTableManager(
			$this->bedrockDataManager,
			$this->runtimeBlockMapper
		);

		$this->biomeTranslator = new BiomeTranslator(
			$this->bedrockDataManager
		);

		$this->chunkTranslator = new ChunkTranslator(
			$this->runtimeBlockMapper,
			$this->biomeTranslator
		);

		$this->translator = new PacketTranslator($this);

		$this->protocolStorage = new ProtocolStorage();
		$this->packetBatchTranslator = new PacketBatchTranslator($this->translator, new TransitionTranslator($this->translator, $this->itemTableManager));
		$this->sessionPreparer = new SessionPreparer($this->protocolStorage, $this->packetBatchTranslator);

		$this->getServer()->getPluginManager()->registerEvents(new EventListener($this), $this);
		$this->getServer()->getPluginManager()->registerEvents(new OlderClientActions($this->protocolStorage), $this);
		$this->getServer()->getPluginManager()->registerEvents(new OlderClientSpawn($this->protocolStorage, $this->getScheduler()), $this);
		$this->getServer()->getPluginManager()->registerEvents(new OlderClientTransactions($this->protocolStorage, $this->getServer()->getCraftingManager()), $this);
		$this->getServer()->getPluginManager()->registerEvents(new TransitionListener($this->protocolStorage, $this->getScheduler(), $this->getServer()->getCraftingManager()), $this);

		(new Metrics($this, 30103));

		$this->registerXboxCodeLogin();
		$this->registerLegacyTransport();
	}

	protected function onDisable() : void{
		$network = $this->getServer()->getNetwork();
		foreach($network->getInterfaces() as $interface){
			if($interface instanceof LegacyNetworkInterface){
				$network->unregisterInterface($interface);
			}
		}
	}

	private function registerXboxCodeLogin() : void{
		if($this->getConfig()->getNested("xbox-code.enabled", false) !== true){
			return;
		}
		$clientId = $this->getConfig()->getNested("xbox-code.client-id", "");
		if(!is_string($clientId) || ($clientId !== "" && !Uuid::isValid($clientId))){
			$this->getLogger()->error("Sign in with a code is disabled: xbox-code.client-id must be empty or the application id of Microsoft Entra");
			return;
		}
		$this->xboxCodeLogin = new XboxCodeLogin($this->getServer()->getAsyncPool(), $this->getLogger(), $clientId);
	}

	/**
	 * Experimental support for 0.14 clients, off unless enabled in the config.
	 */
	private function registerLegacyTransport() : void{
		if($this->getConfig()->getNested("legacy.enabled", false) !== true){
			return;
		}
		$address = $this->getConfig()->getNested("legacy.address", "0.0.0.0");
		$port = $this->getConfig()->getNested("legacy.port", 19134);
		if(!is_string($address) || filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false || !is_int($port) || $port < 1 || $port > 65535){
			$this->getLogger()->error("Legacy support is disabled: legacy.address must be an IPv4 address and legacy.port a port number");
			return;
		}
		$allowedNames = $this->getConfig()->getNested("legacy.allowed-names", []);
		if(!is_array($allowedNames)){
			$this->getLogger()->error("Legacy support is disabled: legacy.allowed-names must be a list");
			return;
		}
		$commands = $this->getConfig()->getNested("legacy.commands", true);
		if(!is_bool($commands)){
			$this->getLogger()->error("Legacy support is disabled: legacy.commands must be true or false");
			return;
		}
		$allowedNames = array_values(array_filter($allowedNames, is_string(...)));
		if($allowedNames === []){
			$this->getLogger()->warning("legacy.allowed-names is empty, no 0.14 client can join");
		}
		$network = $this->getServer()->getNetwork();
		try{
			$network->registerTransport(LegacyTransport::NAME, new LegacyTransport($this->getServer(), new InternetAddress($address, $port, 4), $allowedNames, $commands));
			//the server starts its transports after the plugins are enabled
			$network->activateTransport(LegacyTransport::NAME);
		}catch(\InvalidArgumentException | \LogicException $e){
			$this->getLogger()->error("Legacy support could not be registered, restart the server: " . $e->getMessage());
		}
	}

	private function registerCommands() : void{
		if(!PacketHooker::isRegistered()){
			PacketHooker::register($this);
		}

		$commandMap = $this->getServer()->getCommandMap();
		$commandMap->register(
			'little_brother',
			new ProtocolCommand($this, 'protocol', 'Protocol Description')
		);
	}

	public function getProtocolStorage() : ProtocolStorage{ return $this->protocolStorage; }
	public function getTranslator() : PacketTranslator{ return $this->translator; }
	public function getChunkTranslator() : ChunkTranslator{ return $this->chunkTranslator; }
	public function getBedrockDataManager() : BedrockDataManager{ return $this->bedrockDataManager; }
	public function getItemRuntimeIdMapper() : ItemRuntimeIdMapper{ return $this->itemRuntimeIdMapper; }
	public function getItemTableManager() : ItemTableManager{ return $this->itemTableManager; }
	public function getBiomeTranslator() : BiomeTranslator{ return $this->biomeTranslator; }
	public function getPacketBatchTranslator() : PacketBatchTranslator{ return $this->packetBatchTranslator; }
	public function getRuntimeBlockMapper() : RuntimeBlockMapper{ return $this->runtimeBlockMapper; }
	public function getXboxCodeLogin() : ?XboxCodeLogin{ return $this->xboxCodeLogin; }
	public function getSessionPreparer() : SessionPreparer{ return $this->sessionPreparer; }
}