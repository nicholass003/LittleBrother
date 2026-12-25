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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\MetadataPropertyType;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;


final class OldestActorMetadata{
	private const FLAGS = 0;
	private const FIRST_FLAGS = 0x3f;

	private const PROPERTIES = [
		EntityMetadataProperties::AIR => [1, MetadataPropertyType::SHORT],
		EntityMetadataProperties::NAMETAG => [2, MetadataPropertyType::STRING],
		EntityMetadataProperties::POTION_COLOR => [7, MetadataPropertyType::INT],
		EntityMetadataProperties::POTION_AMBIENT => [8, MetadataPropertyType::BYTE],
		EntityMetadataProperties::LEAD_HOLDER_EID => [23, MetadataPropertyType::LONG]
	];

	private const FLAG_PROPERTIES = [
		EntityMetadataFlags::CAN_SHOW_NAMETAG => 3,
		EntityMetadataFlags::SILENT => 4,
		EntityMetadataFlags::IMMOBILE => 15
	];

	/**
	 * @param array<MetadataEntry> $metadata
	 * @return list<MetadataEntry>
	 */
	public function serverToClient(array $metadata) : array{
		$result = [];
		foreach($metadata as $entry){
			if($entry->id === EntityMetadataProperties::FLAGS){
				$result[] = new MetadataEntry(self::FLAGS, MetadataPropertyType::BYTE, $entry->value & self::FIRST_FLAGS);
				foreach(self::FLAG_PROPERTIES as $flag => $property){
					$result[] = new MetadataEntry($property, MetadataPropertyType::BYTE, ($entry->value >> $flag) & 1);
				}
			}elseif(isset(self::PROPERTIES[$entry->id])){
				[$id, $type] = self::PROPERTIES[$entry->id];
				$result[] = new MetadataEntry($id, $type, $entry->value);
			}
		}
		return $result;
	}
}