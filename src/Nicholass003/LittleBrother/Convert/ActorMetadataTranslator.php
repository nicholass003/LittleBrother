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
namespace Nicholass003\LittleBrother\Convert;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\MetadataPropertyType;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use function intdiv;
use function is_int;

final class ActorMetadataTranslator{
	private const FLAG_PROPERTIES = [EntityMetadataProperties::FLAGS, EntityMetadataProperties::FLAGS2, 139];
	private const FLAGS_PER_PROPERTY = 64;

	private ShiftedIds $properties;
	private ShiftedIds $flags;
	private OldestActorMetadata $oldest;

	/** @var array<int, array<int, int|null>> */
	private array $clientFlags = [];

	public function __construct(){
		$this->oldest = new OldestActorMetadata();
		$this->properties = new ShiftedIds([
			[ProtocolVersion::BE_1_19_40, 120, ShiftedIds::REMOVED],
			[ProtocolVersion::BE_1_17_0, 120, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_16_210, EntityMetadataProperties::FREEZING_EFFECT_STRENGTH, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_16_210, EntityMetadataProperties::RIDER_SEAT_ROTATION_OFFSET, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_10_0, EntityMetadataProperties::HAS_NPC_COMPONENT, ShiftedIds::REPLACED],
			[ProtocolVersion::BE_1_2_13, 24, ShiftedIds::REMOVED],
			[ProtocolVersion::BE_1_1_0, 45, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_1_0, 42, ShiftedIds::REMOVED],
			[ProtocolVersion::BE_1_0_0_P, 53, ShiftedIds::ADDED]
		], [
			ProtocolVersion::BE_1_26_70 => 142,
			ProtocolVersion::BE_1_26_60 => 141,
			ProtocolVersion::BE_1_26_20 => 140,
			ProtocolVersion::BE_1_26_0 => 138,
			ProtocolVersion::BE_1_21_80 => 135,
			ProtocolVersion::BE_1_21_60 => 133,
			ProtocolVersion::BE_1_21_0 => 131,
			ProtocolVersion::BE_1_20_10 => 130,
			ProtocolVersion::BE_1_19_40 => 129,
			ProtocolVersion::BE_1_19_0 => 130,
			ProtocolVersion::BE_1_18_30 => 127,
			ProtocolVersion::BE_1_17_0 => 124,
			ProtocolVersion::BE_1_16_210 => 123,
			ProtocolVersion::BE_1_16_0 => 119,
			ProtocolVersion::BE_1_13_0 => 112,
			ProtocolVersion::BE_1_12_0 => 106,
			ProtocolVersion::BE_1_11_0 => 102,
			ProtocolVersion::BE_1_10_0 => 101,
			ProtocolVersion::BE_1_9_0 => 98,
			ProtocolVersion::BE_1_8_0 => 93,
			ProtocolVersion::BE_1_7_0 => 87,
			ProtocolVersion::BE_1_4_0 => 85,
			ProtocolVersion::BE_1_2_13 => 75,
			ProtocolVersion::BE_0_16_0 => 76
		]);
		$this->flags = new ShiftedIds([
			[ProtocolVersion::BE_1_19_50, EntityMetadataFlags::CAN_DASH, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_16_0, 86, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_11_0, 74, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_7_0, EntityMetadataFlags::ORPHANED, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_2_13, EntityMetadataFlags::WALKER, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_2_0, 44, ShiftedIds::REMOVED],
			[ProtocolVersion::BE_1_1_0, 21, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_1_0, 20, ShiftedIds::ADDED],
			[ProtocolVersion::BE_1_1_0, 19, ShiftedIds::ADDED]
		]);
	}

	/**
	 * @param array<MetadataEntry> $metadata
	 * @return list<MetadataEntry>
	 */
	public function serverToClient(int $protocol, array $metadata) : array{
		if($protocol < ProtocolVersion::BE_0_16_0){
			return $this->oldest->serverToClient($metadata);
		}
		$flags = [];
		$result = [];
		foreach($metadata as $entry){
			foreach(self::FLAG_PROPERTIES as $index => $property){
				if($entry->id === $property && is_int($entry->value)){
					$flags[$index] = $entry->value;
					continue 2;
				}
			}
			$id = $this->properties->serverToClient($protocol, $entry->id);
			if($id !== null){
				$result[] = new MetadataEntry($id, $entry->type, $entry->value);
			}
		}
		foreach($this->translateFlags($protocol, $flags) as $index => $value){
			$id = $this->properties->serverToClient($protocol, self::FLAG_PROPERTIES[$index]);
			if($id !== null){
				$result[] = new MetadataEntry($id, MetadataPropertyType::LONG, $value);
			}
		}
		return $result;
	}

	/**
	 * @param array<int, int> $flags
	 * @return array<int, int>
	 */
	private function translateFlags(int $protocol, array $flags) : array{
		$result = [];
		foreach($flags as $index => $value){
			$result[$index] ??= 0;
			for($bit = 0; $value !== 0 && $bit < self::FLAGS_PER_PROPERTY; $bit++){
				if((($value >> $bit) & 1) === 0){
					continue;
				}
				$flag = $index * self::FLAGS_PER_PROPERTY + $bit;
				$clientFlag = $this->clientFlags[$protocol][$flag] ??= $this->flags->serverToClient($protocol, $flag);
				if($clientFlag !== null){
					$clientIndex = intdiv($clientFlag, self::FLAGS_PER_PROPERTY);
					$result[$clientIndex] = ($result[$clientIndex] ?? 0) | (1 << ($clientFlag % self::FLAGS_PER_PROPERTY));
				}
			}
		}
		return $result;
	}
}