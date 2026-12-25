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

namespace Nicholass003\LittleBrother\Protocol\Translator\Runtime;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LevelEventType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\LevelEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Convert\Block\RuntimeBlockMapper;
use Nicholass003\LittleBrother\Convert\Item\ItemTableManager;
use Nicholass003\LittleBrother\Convert\ShiftedIds;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\network\mcpe\protocol\types\ParticleIds;
use function assert;

final class LevelEventPacketHandler extends RuntimeIdTranslationHandler{
	private const UNDEFINED_PARTICLE = 0;

	private ShiftedIds $particles;

	public function __construct(RuntimeBlockMapper $blockMapper, ItemTableManager $itemTables){
		parent::__construct($blockMapper, $itemTables);
		$this->particles = new ShiftedIds([
			[ProtocolVersion::BE_1_20_60, ParticleIds::BREEZE_WIND_EXPLOSION, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_17_10, ParticleIds::CANDLE_FLAME, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_16_220, 30, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_16_220, 29, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_14_0, 28, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_12_0, 24, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_12_0, 22, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_12_0, ParticleIds::BUBBLE_MANUAL, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_0_0_P, 11, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_0_0_P, 3, ShiftedIds::ADDED]
		], [
			ProtocolVersion::BE_1_26_60 => 105,
			ProtocolVersion::BE_1_26_40 => 104,
			ProtocolVersion::BE_1_26_20 => 101,
			ProtocolVersion::BE_1_26_10 => 100,
			ProtocolVersion::BE_1_21_110 => 98,
			ProtocolVersion::BE_1_21_50 => 97,
			ProtocolVersion::BE_1_21_0 => 93,
			ProtocolVersion::BE_1_20_80 => 92,
			ProtocolVersion::BE_1_20_70 => 91,
			ProtocolVersion::BE_1_20_60 => 89,
			ProtocolVersion::BE_1_20_50 => 88,
			ProtocolVersion::BE_1_20_30 => 86,
			ProtocolVersion::BE_1_19_70 => 85,
			ProtocolVersion::BE_1_19_0 => 84,
			ProtocolVersion::BE_1_17_40 => 83,
			ProtocolVersion::BE_1_17_30 => 82,
			ProtocolVersion::BE_1_17_10 => 81,
			ProtocolVersion::BE_1_17_0 => 80,
			ProtocolVersion::BE_1_16_220 => 72,
			ProtocolVersion::BE_1_16_0 => 70,
			ProtocolVersion::BE_1_14_0 => 67,
			ProtocolVersion::BE_1_12_0 => 57,
			ProtocolVersion::BE_1_8_0 => 54,
			ProtocolVersion::BE_1_4_0 => 44,
			ProtocolVersion::BE_1_0_0_P => 41,
			ProtocolVersion::BE_0_15_0 => 32
		]);
	}

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof LevelEventPacket);

		if($inbound){
			return;
		}

		if($packet->rawEventId !== null && ($packet->rawEventId & LevelEventType::ADD_PARTICLE_MASK->value) !== 0){
			$this->translateParticle($packet, $packet->rawEventId & ~LevelEventType::ADD_PARTICLE_MASK->value, $protocol);
			return;
		}

		$data = $packet->eventData;
		$packet->eventData = match($packet->eventId){
			LevelEventType::PARTICLE_DESTROY,
			LevelEventType::PARTICLE_BLOCK_FORCE_FIELD,
			LevelEventType::PARTICLE_BLOCK_EXPLODE => $this->translateBlockData($data, $protocol),
			LevelEventType::PARTICLE_PUNCH_BLOCK => $this->translatePunchBlock($data, $protocol),
			default => $data,
		};
	}

	private function translateParticle(LevelEventPacket $packet, int $particle, int $protocol) : void{
		if($particle === ParticleIds::TERRAIN){
			$packet->eventData = $this->translateBlockData($packet->eventData, $protocol);
		}elseif($particle === ParticleIds::ITEM_BREAK){
			$table = $this->itemTables->get($protocol);
			if($table !== null){
				[$id, $meta] = $table->serverToClient($packet->eventData >> 16, $packet->eventData & 0xFFFF);
				$packet->eventData = ($id << 16) | $meta;
			}
		}
		$packet->rawEventId = LevelEventType::ADD_PARTICLE_MASK->value | ($this->particles->serverToClient($protocol, $particle) ?? self::UNDEFINED_PARTICLE);
	}

	private function translatePunchBlock(int $data, int $protocol) : int{
		$blockRuntimeId = $data & 0xFFFFFF;
		$face = ($data >> 24) & 0xFF;
		return $this->translateBlockData($blockRuntimeId, $protocol) | ($face << ($protocol < ProtocolVersion::BLOCK_RUNTIME_IDS ? 16 : 24));
	}
}