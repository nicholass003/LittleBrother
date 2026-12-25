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

namespace Nicholass003\LittleBrother\Protocol\Translator;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Axiom;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v428\Serializer\ItemStackSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AddActorPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AddItemActorPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AvailableCommandsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\BiomeDefinitionListPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\BlockActorDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\CraftingDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\CreativeContentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\InventoryContentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\InventorySlotPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\InventoryTransactionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ItemRegistryPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ItemStackRequestPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelChunkPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelSoundEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\MobArmorEquipmentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\MobEquipmentPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PacketIds;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PlayerSkinPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\RequestAbilityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\SetActorDataPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\StartGamePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateAbilitiesPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateBlockPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateBlockSyncedPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdateSubChunkBlocksPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\VirtualContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\Convert\ActorMetadataTranslator;
use Nicholass003\LittleBrother\Convert\Block\FlatChunkConverter;
use Nicholass003\LittleBrother\LittleBrother;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AbilitiesReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AddActorTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AddItemActorTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AddPlayerTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AvailableCommandsTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\BiomeDefinitionListTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\BlockActorDataTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\CraftingDataTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\CreativeContentReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\CreativeContentTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\FlyingReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\InventoryContentTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\InventorySlotTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\InventoryTransactionTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\ItemRegistryTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\ItemStackRequestTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\ItemTableTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\LevelChunkRuntimeHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\LevelEventPacketHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\LevelSoundEventPacketHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\LevelSoundEventReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\MobArmorEquipmentTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\MobEquipmentTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\MovementReplacer;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\PlayerListTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\PlayerSkinTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\SetActorDataTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\StartGameTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\UpdateBlockSyncedTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\UpdateBlockTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\UpdateSubChunkBlocksTranslationHandler;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\VirtualContainerOpenTranslationHandler;
use Nicholass003\LittleBrother\Utils\Debugger;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\PacketPool;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\ServerboundPacket;
use pocketmine\utils\TextFormat;
use function base64_encode;
use function bin2hex;
use function get_debug_type;
use function in_array;
use function is_int;
use function strlen;

final class PacketTranslator{

	/** @var array<int, RuntimePacketHandler> */
	private array $packetHandlers = [];

	/** @var array<int, PacketReplacer> */
	private array $outboundReplacers = [];

	/** @var array<int, array{PacketReplacer, int}> */
	private array $inboundReplacers = [];

	/** @var array<string, true> */
	private array $loggedDrops = [];

	/** @var array<string, CodecBuilder> */
	private array $clientCodecs = [];

	public function __construct(
		private LittleBrother $plugin
	){
		$this->registerHandlers();
	}

	private function registerHandlers() : void{
		$blockMapper = $this->plugin->getRuntimeBlockMapper();
		$itemMapper = $this->plugin->getItemRuntimeIdMapper();
		$itemTables = $this->plugin->getItemTableManager();
		$chunkTranslator = $this->plugin->getChunkTranslator();
		$metadataTranslator = new ActorMetadataTranslator();

		$this->packetHandlers[AddActorPacket::ID] = new AddActorTranslationHandler($blockMapper, $itemTables, $metadataTranslator);
		$this->packetHandlers[AddItemActorPacket::ID] = new AddItemActorTranslationHandler($blockMapper, $itemTables, $metadataTranslator);
		$this->packetHandlers[AddPlayerPacket::ID] = new AddPlayerTranslationHandler($blockMapper, $itemTables, $metadataTranslator);
		$this->packetHandlers[CraftingDataPacket::ID] = new CraftingDataTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[CreativeContentPacket::ID] = new CreativeContentTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[InventoryContentPacket::ID] = new InventoryContentTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[InventorySlotPacket::ID] = new InventorySlotTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[InventoryTransactionPacket::ID] = new InventoryTransactionTranslationHandler($blockMapper, $itemTables);
//		$this->packetHandlers[ItemRegistryPacket::ID] = new ItemRegistryTranslationHandler($itemMapper);
		$this->packetHandlers[ItemRegistryPacket::ID] = new ItemTableTranslationHandler($itemTables);
		$this->packetHandlers[ItemStackRequestPacket::ID] = new ItemStackRequestTranslationHandler();
		$this->packetHandlers[MobArmorEquipmentPacket::ID] = new MobArmorEquipmentTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[MobEquipmentPacket::ID] = new MobEquipmentTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[VirtualContainerOpenPacket::ID] = new VirtualContainerOpenTranslationHandler($blockMapper, $itemTables);

		$this->packetHandlers[PlayerListPacket::ID] = new PlayerListTranslationHandler();
		$this->packetHandlers[PlayerSkinPacket::ID] = new PlayerSkinTranslationHandler();
		$this->packetHandlers[SetActorDataPacket::ID] = new SetActorDataTranslationHandler($metadataTranslator);
		$this->packetHandlers[StartGamePacket::ID] = new StartGameTranslationHandler($this->plugin->getBedrockDataManager(), $itemTables);

		$this->packetHandlers[LevelEventPacket::ID] = new LevelEventPacketHandler($blockMapper, $itemTables);
		$this->packetHandlers[LevelSoundEventPacket::ID] = new LevelSoundEventPacketHandler($blockMapper, $itemTables);
		$this->packetHandlers[UpdateBlockPacket::ID] = new UpdateBlockTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[UpdateBlockSyncedPacket::ID] = new UpdateBlockSyncedTranslationHandler($blockMapper, $itemTables);
		$this->packetHandlers[UpdateSubChunkBlocksPacket::ID] = new UpdateSubChunkBlocksTranslationHandler($blockMapper, $itemTables);

		$this->packetHandlers[AvailableCommandsPacket::ID] = new AvailableCommandsTranslationHandler();
		$this->packetHandlers[BlockActorDataPacket::ID] = new BlockActorDataTranslationHandler();
		$this->packetHandlers[BiomeDefinitionListPacket::ID] = new BiomeDefinitionListTranslationHandler($this->plugin->getBiomeTranslator());
		$this->packetHandlers[LevelChunkPacket::ID] = new LevelChunkRuntimeHandler($chunkTranslator, new FlatChunkConverter($this->plugin->getBiomeTranslator()));

		$this->outboundReplacers[UpdateAbilitiesPacket::ID] = new AbilitiesReplacer();
		$this->outboundReplacers[CreativeContentPacket::ID] = new CreativeContentReplacer();
		$this->outboundReplacers[LevelSoundEventPacket::ID] = new LevelSoundEventReplacer();
		$this->inboundReplacers[AdventureSettingsPacket::ID] = $this->inboundReplacers[RequestAbilityPacket::ID] = [new FlyingReplacer(), ProtocolVersion::FLYING_INPUT];
		$this->inboundReplacers[MovePlayerPacket::ID] = [new MovementReplacer(), ProtocolVersion::MOVEMENT_INPUT];
	}

	public function handle(int $protocol, Packet $packet, bool $inbound) : void{
		if(isset($this->packetHandlers[$packet::ID])){
			$this->packetHandlers[$packet::ID]->translate($protocol, $packet, $inbound);
		}
	}

	private function getClientCodecs(int $protocol, ?MinecraftVersionNetwork $mc) : CodecBuilder{
		if($protocol >= ProtocolVersion::ITEM_EXTRA_DATA_LENGTH || $protocol < ProtocolVersion::SERVER_ITEM_IDS){
			return Axiom::for($protocol, $mc);
		}
		$key = $protocol . "|" . ($mc?->__toString() ?? "*");
		if(!isset($this->clientCodecs[$key])){
			$builder = Axiom::for($protocol, $mc);
			$shieldId = $this->plugin->getItemTableManager()->get($protocol)?->getServerId("minecraft:shield");
			if($shieldId !== null){
				$builder->getCodecType()->override(ItemStack::class, new ItemStackSerializer($shieldId));
			}
			$this->clientCodecs[$key] = $builder;
		}
		return $this->clientCodecs[$key];
	}

	public function translateInbound(int $protocol, string $payload, ?MinecraftVersionNetwork $mc = null) : ?string{
		$builderSource = $this->getClientCodecs($protocol, $mc);
		$builderTarget = Axiom::for(ProtocolInfo::CURRENT_PROTOCOL);

		$debug = Debugger::isDebugEnabled();
		$log = Debugger::isLogEnabled();

		if($debug){
			Debugger::debug("[STRICT][INBOUND] Raw payload length: " . strlen($payload));
		}
		if($log){
			Debugger::log("[STRICT][INBOUND] Raw payload hex: " . bin2hex($payload));
		}

		$reader = new ByteBufferReader($payload);

		try{
			$header = ClientPacketHeader::read($protocol, $reader);
		}catch(\Throwable $e){
			Debugger::debug(TextFormat::RED . "[STRICT][INBOUND] Failed reading packet header: " . $e->getMessage());
			Debugger::debug(TextFormat::RED . "[STRICT][INBOUND] Payload(base64): " . base64_encode($payload));
			return null;
		}

		$wireId = $header & DataPacket::PID_MASK;
		$packetId = $builderSource->fromWireId($wireId);
		if($packetId === null){
			$this->dropUnsupported("IN", $protocol, $wireId, "no packet with this id in client protocol {$protocol}");
			return null;
		}
		$quiet = $this->isNoisy($packetId);

		if($debug){
			Debugger::debug("[STRICT][INBOUND] Packet ID: {$packetId}", ignore: $quiet);
			Debugger::debug("[STRICT][INBOUND] Packet name: " . $this->getPacketName($packetId), ignore: $quiet);
			Debugger::debug("[STRICT][INBOUND] Remaining bytes before decode: " . $reader->getUnreadLength(), ignore: $quiet);
		}

		if($this->shouldBypass($packetId)){
			$this->logPacket("IN ", $protocol, $packetId, "bypassed");
			return $payload;
		}

		$this->logPacket("IN ", $protocol, $packetId, "translating...");

		$codecSource = $builderSource->get($packetId);
		if($codecSource === null){
			$this->dropUnsupported("IN", $protocol, $packetId, "no codec in client protocol {$protocol}");
			return null;
		}

		$codecTarget = $builderTarget->get($packetId);
		[$replacer, $firstProtocolWithout] = $this->inboundReplacers[$packetId] ?? [null, 0];
		if($protocol >= $firstProtocolWithout){
			$replacer = null;
		}
		if($replacer === null && !PacketPool::getInstance()->getPacketById($packetId) instanceof ServerboundPacket){
			$this->dropUnsupported("IN", $protocol, $packetId, "only the server may send it");
			return null;
		}
		if($codecTarget === null && $replacer === null){
			$this->dropUnsupported("IN", $protocol, $packetId, "no codec in server protocol " . ProtocolInfo::CURRENT_PROTOCOL);
			return null;
		}

		try{
			if($debug){
				Debugger::debug("[STRICT][INBOUND] Codec source: " . get_debug_type($codecSource), ignore: $quiet);
			}

			$packet = $codecSource->decode($reader, $builderSource->getCodecType());

			if($debug){
				Debugger::debug("[STRICT][INBOUND] Decode success: " . get_debug_type($packet), ignore: $quiet);
				Debugger::debug("[STRICT][INBOUND] Remaining bytes after decode: " . $reader->getUnreadLength(), ignore: $quiet);
			}

			if($reader->getUnreadLength() > 0){
				if($debug){
					Debugger::debug(TextFormat::YELLOW . "[STRICT][INBOUND] WARNING: Packet not fully consumed for {$packetId}", ignore: $quiet);
				}
				if($log){
					Debugger::log(TextFormat::YELLOW . "[STRICT][INBOUND] Remaining hex: " . bin2hex($reader->readByteArray($reader->getUnreadLength())), ignore: $quiet);
				}
			}
		}catch(\Throwable $e){
			Debugger::debug(TextFormat::RED . "[ERROR] Inbound decode failed for packet ID {$packetId} (protocol {$protocol}): " . $e->getMessage(), ignore: $quiet);
			Debugger::debug(TextFormat::RED . "[STRICT][INBOUND] Trace: " . $e->getTraceAsString(), ignore: $quiet);
			Debugger::debug(TextFormat::RED . "[STRICT][INBOUND] Payload(base64): " . base64_encode($payload), ignore: $quiet);
			return $protocol === ProtocolInfo::CURRENT_PROTOCOL ? $payload : null;
		}

		if(isset($this->packetHandlers[$packetId])){
			try{
				if($debug){
					Debugger::debug("[STRICT][INBOUND] Handler: " . get_debug_type($this->packetHandlers[$packetId]), ignore: $quiet);
				}

				$this->packetHandlers[$packetId]->translate($protocol, $packet, true);

				if($debug){
					Debugger::debug("[STRICT][INBOUND] Handler translation success", ignore: $quiet);
				}
			}catch(\Throwable $e){
				Debugger::debug(TextFormat::RED . "[ERROR] Inbound handler failed for packet ID {$packetId} (protocol {$protocol}): " . $e->getMessage(), ignore: $quiet);
				Debugger::debug(TextFormat::RED . "[STRICT][INBOUND] Handler trace: " . $e->getTraceAsString(), ignore: $quiet);
			}
		}

		if($replacer !== null){
			$packet = $replacer->replace($protocol, $packet);
			$codecTarget = $packet !== null ? $builderTarget->get($packet::ID) : null;
			if($packet === null || $codecTarget === null){
				$this->dropUnsupported("IN", $protocol, $packetId, "no replacement");
				return null;
			}
		}

		try{
			if($debug){
				Debugger::debug("[STRICT][INBOUND] Codec target: " . get_debug_type($codecTarget), ignore: $quiet);
			}

			$writer = new ByteBufferWriter();
			VarInt::writeUnsignedInt($writer, ($header & ~DataPacket::PID_MASK) | $packet::ID); //keeps the sub client ids
			$codecTarget->encode($writer, $packet, $builderTarget->getCodecType());

			$data = $writer->getData();

			if($debug){
				Debugger::debug("[STRICT][INBOUND] Encoded length: " . strlen($data), ignore: $quiet);
			}
			if($log){
				Debugger::log("[STRICT][INBOUND] Encoded hex: " . bin2hex($data), ignore: $quiet);
			}

			return $data;
		}catch(\Throwable $e){
			Debugger::debug(TextFormat::RED . "[ERROR] Inbound encode failed for packet ID {$packetId} (protocol {$protocol}): " . $e->getMessage(), ignore: $quiet);
			Debugger::debug(TextFormat::RED . "[STRICT][INBOUND] Encode trace: " . $e->getTraceAsString(), ignore: $quiet);
			return null;
		}
	}

	public function translateOutbound(int $protocol, string $payload, ?MinecraftVersionNetwork $mc = null) : ?string{
		$builderSource = Axiom::for(ProtocolInfo::CURRENT_PROTOCOL);
		$builderTarget = $this->getClientCodecs($protocol, $mc);

		$debug = Debugger::isDebugEnabled();
		$log = Debugger::isLogEnabled();

		if($debug){
			Debugger::debug("[STRICT][OUTBOUND] Raw payload length: " . strlen($payload));
		}
		if($log){
			Debugger::log("[STRICT][OUTBOUND] Raw payload hex: " . bin2hex($payload));
		}

		$reader = new ByteBufferReader($payload);

		try{
			$header = VarInt::readUnsignedInt($reader);
		}catch(\Throwable $e){
			Debugger::debug(TextFormat::RED . "[STRICT][OUTBOUND] Failed reading packet header: " . $e->getMessage());
			Debugger::log(TextFormat::RED . "[STRICT][OUTBOUND] Payload(base64): " . base64_encode($payload));
			return null;
		}

		$packetId = $header & DataPacket::PID_MASK;
		$quiet = $this->isNoisy($packetId);

		if($debug){
			Debugger::debug("[STRICT][OUTBOUND] Packet ID: {$packetId}", ignore: $quiet);
			Debugger::debug("[STRICT][OUTBOUND] Packet name: " . $this->getPacketName($packetId), ignore: $quiet);
			Debugger::debug("[STRICT][OUTBOUND] Remaining bytes before decode: " . $reader->getUnreadLength(), ignore: $quiet);
		}

		if($this->shouldBypass($packetId)){
			$this->logPacket("OUT", $protocol, $packetId, "bypassed");
			return $payload;
		}

		$this->logPacket("OUT", $protocol, $packetId, "translating...");

		$codecSource = $builderSource->get($packetId);
		if($codecSource === null){
			$this->dropUnsupported("OUT", $protocol, $packetId, "no codec in server protocol " . ProtocolInfo::CURRENT_PROTOCOL);
			return null;
		}

		$codecTarget = $builderTarget->get($packetId);
		$replacer = $codecTarget === null ? $this->outboundReplacers[$packetId] ?? null : null;
		if($codecTarget === null && $replacer === null){
			$this->dropUnsupported("OUT", $protocol, $packetId, "not available in client protocol {$protocol}");
			return null;
		}

		try{
			if($debug){
				Debugger::debug("[STRICT][OUTBOUND] Codec source: " . get_debug_type($codecSource), ignore: $quiet);
			}

			$packet = $codecSource->decode($reader, $builderSource->getCodecType());

			if($debug){
				Debugger::debug("[STRICT][OUTBOUND] Decode success: " . get_debug_type($packet), ignore: $quiet);
				Debugger::debug("[STRICT][OUTBOUND] Remaining bytes after decode: " . $reader->getUnreadLength(), ignore: $quiet);
			}

			if($reader->getUnreadLength() > 0){
				if($debug){
					Debugger::debug(TextFormat::YELLOW . "[STRICT][OUTBOUND] WARNING: Packet not fully consumed for {$packetId}", ignore: $quiet);
				}
				if($log){
					Debugger::log(TextFormat::YELLOW . "[STRICT][OUTBOUND] Remaining hex: " . bin2hex($reader->readByteArray($reader->getUnreadLength())), ignore: $quiet);
				}
			}
		}catch(\Throwable $e){
			Debugger::debug(TextFormat::RED . "[ERROR] Outbound decode failed for packet ID {$packetId} (protocol {$protocol}): " . $e->getMessage(), ignore: $quiet);
			Debugger::debug(TextFormat::RED . "[STRICT][OUTBOUND] Trace: " . $e->getTraceAsString(), ignore: $quiet);
			Debugger::debug(TextFormat::RED . "[STRICT][OUTBOUND] Payload(base64): " . base64_encode($payload), ignore: $quiet);
			return $protocol === ProtocolInfo::CURRENT_PROTOCOL ? $payload : null;
		}

		if(isset($this->packetHandlers[$packetId])){
			try{
				if($debug){
					Debugger::debug("[STRICT][OUTBOUND] Handler: " . get_debug_type($this->packetHandlers[$packetId]), ignore: $quiet);
				}

				$this->packetHandlers[$packetId]->translate($protocol, $packet, false);

				if($debug){
					Debugger::debug("[STRICT][OUTBOUND] Handler translation success", ignore: $quiet);
				}
			}catch(\Throwable $e){
				Debugger::debug(TextFormat::RED . "[ERROR] Outbound handler failed for packet ID {$packetId} (protocol {$protocol}): " . $e->getMessage(), ignore: $quiet);
				Debugger::debug(TextFormat::RED . "[STRICT][OUTBOUND] Handler trace: " . $e->getTraceAsString(), ignore: $quiet);
			}
		}

		if($replacer !== null){
			$packet = $replacer->replace($protocol, $packet);
			$codecTarget = $packet !== null ? $builderTarget->get($packet::ID) : null;
			if($packet === null || $codecTarget === null){
				$this->dropUnsupported("OUT", $protocol, $packetId, "no replacement");
				return null;
			}
		}

		try{
			if($debug){
				Debugger::debug("[STRICT][OUTBOUND] Codec target: " . get_debug_type($codecTarget), ignore: $quiet);
			}

			$writer = new ByteBufferWriter();
			ClientPacketHeader::write($protocol, $writer, ($header & ~DataPacket::PID_MASK) | $builderTarget->toWireId($packet::ID)); //keeps the sub client ids
			$codecTarget->encode($writer, $packet, $builderTarget->getCodecType());

			$data = $writer->getData();

			if($debug){
				Debugger::debug("[STRICT][OUTBOUND] Encoded length: " . strlen($data), ignore: $quiet);
			}
			if($log){
				Debugger::log("[STRICT][OUTBOUND] Encoded hex: " . bin2hex($data), ignore: $quiet);
			}

			return $data;
		}catch(\Throwable $e){
			Debugger::debug(TextFormat::RED . "[ERROR] Outbound encode failed for packet ID {$packetId} (protocol {$protocol}): " . $e->getMessage(), ignore: $quiet);
			Debugger::debug(TextFormat::RED . "[STRICT][OUTBOUND] Encode trace: " . $e->getTraceAsString(), ignore: $quiet);
			return null;
		}
	}

	private function dropUnsupported(string $direction, int $protocol, int $packetId, string $reason) : void{
		$key = "{$direction}:{$protocol}:{$packetId}";
		if(isset($this->loggedDrops[$key])){
			return;
		}
		$this->loggedDrops[$key] = true;

		$name = $this->getPacketName($packetId);
		Debugger::debug(TextFormat::YELLOW . "[DROP][{$direction}] {$name} (ID {$packetId}, protocol {$protocol}): {$reason}");
	}

	private function isNoisy(int $packetId) : bool{
		return $packetId === PacketIds::PLAYER_AUTH_INPUT || $packetId === PacketIds::LEVEL_CHUNK;
	}

	private function logPacket(string $direction, int $protocol, int $packetId, string $extra) : void{
		if(!Debugger::isDebugEnabled()){
			return;
		}
		$name = $this->getPacketName($packetId);
		Debugger::debug(TextFormat::GRAY . "  {$direction} [{$protocol}] ID:{$packetId} ({$name}) {$extra}", ignore: $this->isNoisy($packetId));
	}

	private function getPacketName(int $pid) : string{
		static $map = null;
		if($map === null){
			$map = [];
			$ref = new \ReflectionClass(PacketIds::class);
			foreach($ref->getConstants() as $name => $value){
				if(is_int($value)){
					$map[$value] = $name;
				}
			}
		}
		return $map[$pid] ?? "UNKNOWN";
	}

	private function shouldBypass(int $packetId) : bool{
		return in_array($packetId, [], true);
	}
}