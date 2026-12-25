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

namespace Nicholass003\LittleBrother\Protocol\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\ActorEventType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LevelEventType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LevelSoundType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\MovePlayerMode;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\PlayStatusType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\TextType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\Runtime\AbilitiesReplacer;
use function json_encode;
use function min;
use const JSON_THROW_ON_ERROR;

final class OutboundConverter{
	private const LAST_GAMEMODE = 2;
	private const CREATIVE = 1;
	private const SEED = -1;
	private const DAY_CYCLE_NOT_STOPPED = -1;
	private const OLDEST_DAY_CYCLE_NOT_STOPPED = 1;

	private const MOVE_FLAG_GROUND = 1;
	private const MOVE_FLAG_TELEPORT = 2;

	private const TITLE_TYPES = [2 => Transition\TextPacket::TYPE_TIP, 3 => Transition\TextPacket::TYPE_POPUP, 4 => Transition\TextPacket::TYPE_TIP];

	private const LAST_EFFECT = 25;
	private const LAST_EFFECT_OLDEST = 23;

	private const RESPAWN_EVENT_OLDEST = 17;
	private const LAST_ACTOR_EVENT = 57;

	private const LEVEL_EVENTS_OLDEST = [[1000, 1022], [2000, 2004], [3001, 3004], [4000, 4000], [9800, 9800], [0x4000, 0x7fff]];

	private const PERMISSION_HOST = 2;
	private const FLAG_AUTO_JUMP = 0x20;
	private const FLAG_ALLOW_FLIGHT = 0x40;
	private const FLAG_NO_CLIP = 0x80;
	private const FLAG_AUTO_JUMP_OLDEST = 0x40;
	private const FLAG_ALLOW_FLIGHT_OLDEST = 0x80;
	private const FLAG_NO_CLIP_OLDEST = 0x100;

	private const COMMAND_OVERLOADS = ["default" => ["input" => ["parameters" => [["name" => "args", "type" => "rawtext", "optional" => true]]], "output" => []]];

	private const SOUND_PITCH = 1;
	private const PLACE_SOUND_EVENT = 1052; //of 0.15 only, later it is the sound of a totem
	private const SOUND_POSITION_SCALE = 8;

	/** @var array<int, \Closure> */
	private array $converters;

	private ActorConverter $actors;
	private WindowConverter $windows;
	private TileConverter $tiles;
	private ChunkConverter $chunks;
	private LevelSoundIds $soundIds;
	private AbilitiesReplacer $abilities;

	public function __construct(ItemTableManager $itemTables){
		$this->actors = new ActorConverter();
		$this->windows = new WindowConverter();
		$this->tiles = new TileConverter($itemTables);
		$this->chunks = new ChunkConverter($this->tiles);
		$this->soundIds = new LevelSoundIds();
		$this->abilities = new AbilitiesReplacer();

		$this->converters = [
			Packet\ActorEventPacket::ID => $this->convertActorEvent(...),
			Packet\AddActorPacket::ID => $this->actors->convertActor(...),
			Packet\AddItemActorPacket::ID => $this->actors->convertItem(...),
			Packet\AddPaintingPacket::ID => $this->actors->convertPainting(...),
			Packet\AddPlayerPacket::ID => $this->actors->convertPlayer(...),
			Packet\AnimatePacket::ID => $this->convertAnimate(...),
			Packet\AvailableCommandsPacket::ID => $this->convertCommands(...),
			Packet\BlockActorDataPacket::ID => $this->convertTile(...),
			Packet\BlockEventPacket::ID => $this->convertBlockEvent(...),
			Packet\BossEventPacket::ID => $this->convertBossEvent(...),
			Packet\ChangeDimensionPacket::ID => $this->convertChangeDimension(...),
			Packet\ChunkRadiusUpdatedPacket::ID => $this->convertChunkRadius(...),
			Packet\ClientboundMapItemDataPacket::ID => $this->convertMap(...),
			Packet\ContainerClosePacket::ID => $this->windows->convertClose(...),
			Packet\ContainerOpenPacket::ID => $this->windows->convertOpen(...),
			Packet\ContainerSetDataPacket::ID => $this->windows->convertData(...),
			Packet\CraftingDataPacket::ID => $this->windows->convertRecipes(...),
			Packet\CreativeContentPacket::ID => $this->windows->convertCreative(...),
			Packet\DisconnectPacket::ID => $this->convertDisconnect(...),
			Packet\HurtArmorPacket::ID => $this->convertHurtArmor(...),
			Packet\InventoryContentPacket::ID => $this->windows->convertContent(...),
			Packet\InventorySlotPacket::ID => $this->windows->convertSlot(...),
			Packet\LevelChunkPacket::ID => $this->chunks->convert(...),
			Packet\LevelEventPacket::ID => $this->convertLevelEvent(...),
			Packet\LevelSoundEventPacket::ID => $this->convertLevelSound(...),
			Packet\MobArmorEquipmentPacket::ID => $this->actors->convertArmor(...),
			Packet\MobEffectPacket::ID => $this->convertEffect(...),
			Packet\MobEquipmentPacket::ID => $this->actors->convertHeldItem(...),
			Packet\MoveActorAbsolutePacket::ID => $this->convertMoveActor(...),
			Packet\MovePlayerPacket::ID => $this->convertMovePlayer(...),
			Packet\PlaySoundPacket::ID => $this->convertSound(...),
			Packet\PlayStatusPacket::ID => $this->convertStatus(...),
			Packet\PlayerListPacket::ID => $this->actors->convertPlayerList(...),
			Packet\RemoveActorPacket::ID => $this->convertRemoveActor(...),
			Packet\ResourcePackChunkDataPacket::ID => $this->convertPackChunk(...),
			Packet\ResourcePackDataInfoPacket::ID => $this->convertPackData(...),
			Packet\ResourcePackStackPacket::ID => $this->convertPackStack(...),
			Packet\ResourcePacksInfoPacket::ID => $this->convertPacksInfo(...),
			Packet\RespawnPacket::ID => $this->convertRespawn(...),
			Packet\SetActorDataPacket::ID => $this->convertActorData(...),
			Packet\SetActorLinkPacket::ID => $this->actors->convertLink(...),
			Packet\SetActorMotionPacket::ID => $this->convertMotion(...),
			Packet\SetDifficultyPacket::ID => $this->convertDifficulty(...),
			Packet\SetHealthPacket::ID => $this->convertHealth(...),
			Packet\SetPlayerGameTypePacket::ID => $this->convertGamemode(...),
			Packet\SetSpawnPositionPacket::ID => $this->convertSpawnPosition(...),
			Packet\SetTimePacket::ID => $this->convertTime(...),
			Packet\SetTitlePacket::ID => $this->convertTitle(...),
			Packet\StartGamePacket::ID => $this->convertStartGame(...),
			Packet\StopSoundPacket::ID => $this->convertStopSound(...),
			Packet\TakeItemActorPacket::ID => $this->convertTakeItem(...),
			Packet\TextPacket::ID => $this->convertText(...),
			Packet\TransferPacket::ID => $this->convertTransfer(...),
			Packet\UpdateAbilitiesPacket::ID => $this->convertAbilities(...),
			Packet\UpdateAttributesPacket::ID => $this->actors->convertAttributes(...),
			Packet\UpdateBlockPacket::ID => $this->convertBlock(...)
		];
	}

	public function supports(int $packetId) : bool{
		return isset($this->converters[$packetId]);
	}

	/** @return list<Packet\Packet> */
	public function convert(TransitionSession $session, Packet\Packet $packet) : array{
		return ($this->converters[$packet::ID])($session, $packet);
	}

	/** @return list<Packet\Packet> */
	private function convertStatus(TransitionSession $session, Packet\PlayStatusPacket $packet) : array{
		$result = new Transition\PlayStatusPacket();
		$result->status = $packet->status;
		if($packet->status !== PlayStatusType::PLAYER_SPAWN || $session->spawnPosition === null){
			return [$result];
		}
		//they do not leave the loading screen without it
		$respawn = new Transition\RespawnPacket();
		$respawn->position = $session->spawnPosition;
		return [$respawn, $result];
	}

	/** @return list<Packet\Packet> */
	private function convertDisconnect(TransitionSession $session, Packet\DisconnectPacket $packet) : array{
		$result = new Transition\DisconnectPacket();
		$result->hideDisconnectionScreen = $packet->message === null;
		$result->message = $packet->message ?? "";
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertPacksInfo(TransitionSession $session, Packet\ResourcePacksInfoPacket $packet) : array{
		$result = new Transition\ResourcePacksInfoPacket();
		$result->mustAccept = $packet->mustAccept;
		$result->resourcePackEntries = $packet->resourcePackEntries;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertPackStack(TransitionSession $session, Packet\ResourcePackStackPacket $packet) : array{
		$result = new Transition\ResourcePackStackPacket();
		$result->mustAccept = $packet->mustAccept;
		$result->resourcePackStack = $packet->resourcePackStack;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertPackData(TransitionSession $session, Packet\ResourcePackDataInfoPacket $packet) : array{
		$result = new Transition\ResourcePackDataInfoPacket();
		$result->packId = $packet->packId;
		$result->maxChunkSize = $packet->maxChunkSize;
		$result->chunkCount = $packet->chunkCount;
		$result->compressedPackSize = $packet->compressedPackSize;
		$result->sha256 = $packet->sha256;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertPackChunk(TransitionSession $session, Packet\ResourcePackChunkDataPacket $packet) : array{
		$result = new Transition\ResourcePackChunkDataPacket();
		$result->packId = $packet->packId;
		$result->chunkIndex = $packet->chunkIndex;
		$result->offset = $packet->offset;
		$result->data = $packet->data;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertStartGame(TransitionSession $session, Packet\StartGamePacket $packet) : array{
		$session->ownActorId = $packet->actorRuntimeId;
		$session->spawnPosition = $packet->position;

		$settings = $packet->levelSettings;
		$result = new Transition\StartGamePacket();
		$result->actorUniqueId = $session->actorIdToClient($packet->actorUniqueId);
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->playerGamemode = self::getGamemode($session, $packet->gamemode);
		$result->position = $packet->position;
		$result->pitch = $packet->pitch;
		$result->yaw = $packet->yaw;
		$result->seed = self::SEED;
		$result->dimension = $settings->spawnSettings->dimension;
		$result->generator = $settings->generator;
		//0.15 and 0.16 have no gamemode for the player alone
		$result->worldGamemode = $session->protocol < ProtocolVersion::SUB_CHUNKS ? $result->playerGamemode : self::getGamemode($session, $settings->worldGamemode);
		$result->difficulty = $settings->difficulty;
		$result->spawnPosition = $settings->spawnPosition;
		$result->hasAchievementsDisabled = $settings->hasAchievementsDisabled;
		$result->dayCycleStopTime = $session->protocol < ProtocolVersion::VARINTS ? self::OLDEST_DAY_CYCLE_NOT_STOPPED : self::DAY_CYCLE_NOT_STOPPED;
		$result->eduMode = false;
		$result->rainLevel = $settings->rainLevel;
		$result->lightningLevel = $settings->lightningLevel;
		$result->commandsEnabled = true;
		$result->isTexturePacksRequired = $settings->isTexturePacksRequired;
		$result->levelId = $packet->levelId;
		$result->worldName = $packet->worldName;
		$result->premiumWorldTemplateId = $packet->premiumWorldTemplateId;

		$commands = new Transition\SetCommandsEnabledPacket();
		$commands->enabled = true;
		return [$result, $commands];
	}

	private static function getGamemode(TransitionSession $session, int $gamemode) : int{
		if($gamemode > self::LAST_GAMEMODE){
			return self::CREATIVE;
		}
		return $session->protocol < ProtocolVersion::SUB_CHUNKS ? $gamemode & self::CREATIVE : $gamemode;
	}

	/** @return list<Packet\Packet> */
	private function convertGamemode(TransitionSession $session, Packet\SetPlayerGameTypePacket $packet) : array{
		$result = new Transition\SetPlayerGameTypePacket();
		$result->gamemode = self::getGamemode($session, $packet->gamemode);
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertRespawn(TransitionSession $session, Packet\RespawnPacket $packet) : array{
		$result = new Transition\RespawnPacket();
		$result->position = $packet->position;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertSpawnPosition(TransitionSession $session, Packet\SetSpawnPositionPacket $packet) : array{
		$result = new Transition\SetSpawnPositionPacket();
		$result->spawnType = $packet->spawnType;
		$result->spawnPosition = $packet->spawnPosition;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertChangeDimension(TransitionSession $session, Packet\ChangeDimensionPacket $packet) : array{
		$result = new Transition\ChangeDimensionPacket();
		$result->dimension = $packet->dimension;
		$result->position = $packet->position;
		$result->respawn = $packet->respawn;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertChunkRadius(TransitionSession $session, Packet\ChunkRadiusUpdatedPacket $packet) : array{
		$result = new Transition\ChunkRadiusUpdatedPacket();
		$result->radius = $packet->radius;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertTime(TransitionSession $session, Packet\SetTimePacket $packet) : array{
		$result = new Transition\SetTimePacket();
		$result->time = $packet->time;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertDifficulty(TransitionSession $session, Packet\SetDifficultyPacket $packet) : array{
		$result = new Transition\SetDifficultyPacket();
		$result->difficulty = $packet->difficulty;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertHealth(TransitionSession $session, Packet\SetHealthPacket $packet) : array{
		$result = new Transition\SetHealthPacket();
		$result->health = $packet->health;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertHurtArmor(TransitionSession $session, Packet\HurtArmorPacket $packet) : array{
		$result = new Transition\HurtArmorPacket();
		$result->health = $packet->health;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertTransfer(TransitionSession $session, Packet\TransferPacket $packet) : array{
		$result = new Transition\TransferPacket();
		$result->address = $packet->address;
		$result->port = $packet->port;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertText(TransitionSession $session, Packet\TextPacket $packet) : array{
		$result = new Transition\TextPacket();
		$result->type = match($packet->type){
			TextType::CHAT => Transition\TextPacket::TYPE_CHAT,
			TextType::TRANSLATION => Transition\TextPacket::TYPE_TRANSLATION,
			TextType::POPUP, TextType::JUKEBOX_POPUP => Transition\TextPacket::TYPE_POPUP,
			TextType::TIP => Transition\TextPacket::TYPE_TIP,
			TextType::SYSTEM => Transition\TextPacket::TYPE_SYSTEM,
			default => Transition\TextPacket::TYPE_RAW
		};
		$result->parameters = $packet->parameters;
		if($result->type === Transition\TextPacket::TYPE_POPUP){
			$result->sourceName = $packet->message; //the message is a second line
		}else{
			$result->sourceName = $packet->sourceName;
			$result->message = $packet->message;
		}
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertTitle(TransitionSession $session, Packet\SetTitlePacket $packet) : array{
		if($session->protocol >= ProtocolVersion::TITLES){
			$result = new Transition\SetTitlePacket();
			$result->type = $packet->type;
			$result->text = $packet->text;
			$result->fadeInTime = $packet->fadeInTime;
			$result->stayTime = $packet->stayTime;
			$result->fadeOutTime = $packet->fadeOutTime;
			return [$result];
		}
		if(!isset(self::TITLE_TYPES[$packet->type]) || $packet->text === ""){
			return [];
		}
		$result = new Transition\TextPacket();
		$result->type = self::TITLE_TYPES[$packet->type];
		if($result->type === Transition\TextPacket::TYPE_POPUP){
			$result->sourceName = $packet->text;
		}else{
			$result->message = $packet->text;
		}
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertCommands(TransitionSession $session, Packet\AvailableCommandsPacket $packet) : array{
		$commands = [];
		foreach($packet->commandData as $command){
			$commands[$command->name] = ["versions" => [["aliases" => [], "description" => $command->description, "overloads" => self::COMMAND_OVERLOADS, "permission" => "any"]]];
		}
		if($commands === []){
			return [];
		}
		$result = new Transition\AvailableCommandsPacket();
		$result->commands = json_encode($commands, JSON_THROW_ON_ERROR);
		$result->unknown = "";
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertAbilities(TransitionSession $session, Packet\UpdateAbilitiesPacket $packet) : array{
		$abilities = $this->abilities->replace($session->protocol, $packet);
		if(!$abilities instanceof Packet\AdventureSettingsPacket || $abilities->targetActorUniqueId !== $session->ownActorId){
			return [];
		}
		$result = new Transition\AdventureSettingsPacket();
		$result->globalPermission = self::PERMISSION_HOST;
		$result->userPermission = $session->protocol < ProtocolVersion::SUB_CHUNKS ? self::PERMISSION_HOST : min($abilities->commandPermission, 1);
		$result->flags = $abilities->flags;
		if($session->protocol < ProtocolVersion::VARINTS){
			$result->flags = ($abilities->flags & self::FLAG_AUTO_JUMP) !== 0 ? self::FLAG_AUTO_JUMP_OLDEST : 0;
			$result->flags |= ($abilities->flags & self::FLAG_ALLOW_FLIGHT) !== 0 ? self::FLAG_ALLOW_FLIGHT_OLDEST : 0;
			$result->flags |= ($abilities->flags & self::FLAG_NO_CLIP) !== 0 ? self::FLAG_NO_CLIP_OLDEST : 0;
		}
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertMoveActor(TransitionSession $session, Packet\MoveActorAbsolutePacket $packet) : array{
		$result = new Transition\MoveEntityPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->position = $packet->position;
		$result->pitch = $packet->pitch;
		$result->yaw = $packet->yaw;
		$result->headYaw = $packet->headYaw;
		$result->onGround = ($packet->flags & self::MOVE_FLAG_GROUND) !== 0;
		$result->teleported = ($packet->flags & self::MOVE_FLAG_TELEPORT) !== 0;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertMovePlayer(TransitionSession $session, Packet\MovePlayerPacket $packet) : array{
		$result = new Transition\MovePlayerPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->position = $packet->position;
		$result->pitch = $packet->pitch;
		$result->yaw = $packet->yaw;
		$result->headYaw = $packet->headYaw;
		//the older clients only turn the player for it
		$result->mode = $packet->mode === MovePlayerMode::MODE_TELEPORT && $session->protocol < ProtocolVersion::EVERYTHING_BATCHED ? MovePlayerMode::MODE_RESET : $packet->mode;
		$result->onGround = $packet->onGround;
		$result->ridingActorRuntimeId = $packet->ridingActorRuntimeId;
		$result->teleportCause = $packet->teleportCause;
		$result->teleportItem = $packet->teleportItem;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertMotion(TransitionSession $session, Packet\SetActorMotionPacket $packet) : array{
		$result = new Transition\SetEntityMotionPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->motion = $packet->motion;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertActorData(TransitionSession $session, Packet\SetActorDataPacket $packet) : array{
		if($packet->metadata === []){
			return [];
		}
		$result = new Transition\SetEntityDataPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->metadata = $packet->metadata;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertRemoveActor(TransitionSession $session, Packet\RemoveActorPacket $packet) : array{
		$result = new Transition\RemoveEntityPacket();
		$result->actorUniqueId = $session->actorIdToClient($packet->actorUniqueId);
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertTakeItem(TransitionSession $session, Packet\TakeItemActorPacket $packet) : array{
		$result = new Transition\TakeItemEntityPacket();
		$result->itemActorRuntimeId = $packet->itemActorRuntimeId;
		$result->takerActorRuntimeId = $session->actorIdToClient($packet->takerActorRuntimeId);
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertAnimate(TransitionSession $session, Packet\AnimatePacket $packet) : array{
		$result = new Transition\AnimatePacket();
		$result->action = $packet->action->toPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertActorEvent(TransitionSession $session, Packet\ActorEventPacket $packet) : array{
		$isOldest = $session->protocol < ProtocolVersion::SUB_CHUNKS;
		$event = $packet->eventId->toPacket();
		if($event > ($isOldest ? ActorEventType::RESPAWN->value : self::LAST_ACTOR_EVENT)){
			return [];
		}
		$result = new Transition\EntityEventPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->eventId = $isOldest && $packet->eventId === ActorEventType::RESPAWN ? self::RESPAWN_EVENT_OLDEST : $event;
		$result->eventData = $packet->eventData;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertEffect(TransitionSession $session, Packet\MobEffectPacket $packet) : array{
		if($packet->effectId > ($session->protocol < ProtocolVersion::SUB_CHUNKS ? self::LAST_EFFECT_OLDEST : self::LAST_EFFECT)){
			return [];
		}
		$result = new Transition\MobEffectPacket();
		$result->actorRuntimeId = $session->actorIdToClient($packet->actorRuntimeId);
		$result->eventId = $packet->eventId;
		$result->effectId = $packet->effectId;
		$result->amplifier = $packet->amplifier;
		$result->particles = $packet->particles;
		$result->duration = $packet->duration;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertBlock(TransitionSession $session, Packet\UpdateBlockPacket $packet) : array{
		if($packet->dataLayerId !== 0){
			return [];
		}
		$result = new Transition\UpdateBlockPacket();
		$result->blockPosition = $packet->blockPosition;
		$result->blockId = $packet->legacyBlockId ?? 0;
		$result->blockData = $packet->legacyBlockData ?? 0;
		$result->flags = $packet->flags;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertBlockEvent(TransitionSession $session, Packet\BlockEventPacket $packet) : array{
		$result = new Transition\BlockEventPacket();
		$result->blockPosition = $packet->blockPosition;
		$result->eventType = $packet->eventType;
		$result->eventData = $packet->eventData;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertTile(TransitionSession $session, Packet\BlockActorDataPacket $packet) : array{
		$tiles = $this->tiles->convert($session->protocol, $packet->nbtData);
		if($tiles === ""){
			return [];
		}
		$result = new Transition\BlockEntityDataPacket();
		$result->blockPosition = $packet->blockPosition;
		$result->nbtData = $tiles;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertLevelEvent(TransitionSession $session, Packet\LevelEventPacket $packet) : array{
		$event = $packet->rawEventId ?? $packet->eventId->value;
		if($event === LevelEventType::UNKNOWN->value || $packet->position === null || ($session->protocol < ProtocolVersion::SUB_CHUNKS && !self::isOldestLevelEvent($event))){
			return [];
		}
		$result = new Transition\LevelEventPacket();
		$result->eventId = $event;
		$result->position = $packet->position;
		$result->eventData = $packet->eventData;
		return [$result];
	}

	private static function isOldestLevelEvent(int $event) : bool{
		foreach(self::LEVEL_EVENTS_OLDEST as [$first, $last]){
			if($event >= $first && $event <= $last){
				return true;
			}
		}
		return false;
	}

	/** @return list<Packet\Packet> */
	private function convertLevelSound(TransitionSession $session, Packet\LevelSoundEventPacket $packet) : array{
		if($session->protocol < ProtocolVersion::LEVEL_SOUNDS){
			if($packet->sound !== LevelSoundType::PLACE){
				return [];
			}
			$result = new Transition\LevelEventPacket();
			$result->eventId = self::PLACE_SOUND_EVENT;
			$result->position = $packet->position;
			$result->eventData = $packet->extraData;
			return [$result];
		}
		$sound = $this->soundIds->get($session->protocol, $packet->sound);
		if($sound === null){
			return [];
		}
		$result = new Transition\LevelSoundEventPacket();
		$result->sound = $sound;
		$result->position = $packet->position;
		$result->extraData = $packet->extraData;
		$result->pitch = self::SOUND_PITCH;
		$result->isBabyMob = $packet->isBabyMob;
		$result->disableRelativeVolume = $packet->disableRelativeVolume;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertSound(TransitionSession $session, Packet\PlaySoundPacket $packet) : array{
		$result = new Transition\PlaySoundPacket();
		$result->soundName = $packet->soundName;
		$result->blockPosition = new BlockPosition((int) ($packet->position->x * self::SOUND_POSITION_SCALE), (int) ($packet->position->y * self::SOUND_POSITION_SCALE), (int) ($packet->position->z * self::SOUND_POSITION_SCALE));
		$result->volume = $packet->volume;
		$result->pitch = $packet->pitch;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertStopSound(TransitionSession $session, Packet\StopSoundPacket $packet) : array{
		$result = new Transition\StopSoundPacket();
		$result->soundName = $packet->soundName;
		$result->stopAll = $packet->stopAll;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertBossEvent(TransitionSession $session, Packet\BossEventPacket $packet) : array{
		$result = new Transition\BossEventPacket();
		$result->bossActorUniqueId = $session->actorIdToClient($packet->bossActorUniqueId);
		$result->eventType = $packet->eventType;
		$result->playerActorUniqueId = $session->actorIdToClient($packet->playerActorUniqueId);
		$result->title = $packet->title;
		$result->healthPercent = $packet->healthPercent;
		$result->darkenScreen = (int) $packet->darkenScreen;
		$result->color = $packet->color;
		$result->overlay = $packet->overlay;
		return [$result];
	}

	/** @return list<Packet\Packet> */
	private function convertMap(TransitionSession $session, Packet\ClientboundMapItemDataPacket $packet) : array{
		$result = new Transition\ClientboundMapItemDataPacket();
		$result->mapId = $packet->mapId;
		$result->flags = $packet->type->flags;
		$result->parentMapIds = $packet->parentMapIds ?? [];
		$result->scale = $packet->scale ?? 0;
		$result->decorations = $packet->decorations ?? [];
		$result->xOffset = $packet->xOffset ?? 0;
		$result->yOffset = $packet->yOffset ?? 0;
		$result->colors = $packet->colors;
		return [$result];
	}
}