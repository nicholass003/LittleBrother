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

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\UpdateAbilitiesPacket;
use Nicholass003\LittleBrother\Protocol\Translator\PacketReplacer;
use pocketmine\network\mcpe\protocol\types\AbilitiesLayer;
use function assert;

final class AbilitiesReplacer implements PacketReplacer{
	private const FLAG_AUTO_JUMP = 0x20;

	private const FLAGS = [
		AbilitiesLayer::ABILITY_ALLOW_FLIGHT => 0x40,
		AbilitiesLayer::ABILITY_NO_CLIP => 0x80,
		AbilitiesLayer::ABILITY_WORLD_BUILDER => 0x100,
		AbilitiesLayer::ABILITY_FLYING => self::FLAG_FLYING,
		AbilitiesLayer::ABILITY_MUTED => 0x400
	];

	private const ACTION_PERMISSIONS = [
		AbilitiesLayer::ABILITY_MINE => 0x01,
		AbilitiesLayer::ABILITY_DOORS_AND_SWITCHES => 0x02,
		AbilitiesLayer::ABILITY_OPEN_CONTAINERS => 0x04,
		AbilitiesLayer::ABILITY_ATTACK_PLAYERS => 0x08,
		AbilitiesLayer::ABILITY_ATTACK_MOBS => 0x10,
		AbilitiesLayer::ABILITY_OPERATOR => 0x20,
		AbilitiesLayer::ABILITY_TELEPORT => 0x80,
		AbilitiesLayer::ABILITY_BUILD => 0x100
	];

	public const FLAG_FLYING = 0x200;

	public function replace(int $protocol, Packet $packet) : Packet{
		assert($packet instanceof UpdateAbilitiesPacket);

		$abilities = [];
		foreach($packet->data->abilityLayers as $layer){
			$abilities = $layer->abilities + $abilities; //later layers override
		}

		$result = new AdventureSettingsPacket();
		$result->flags = self::FLAG_AUTO_JUMP | $this->getFlags($abilities, self::FLAGS);
		$result->commandPermission = $packet->data->commandPermission;
		$result->actionPermissions = $this->getFlags($abilities, self::ACTION_PERMISSIONS);
		$result->playerPermission = $packet->data->playerPermission;
		$result->targetActorUniqueId = $packet->data->targetActorUniqueId;
		return $result;
	}

	/**
	 * @param array<int, bool> $abilities
	 * @param array<int, int>  $map
	 */
	private function getFlags(array $abilities, array $map) : int{
		$flags = 0;
		foreach($map as $ability => $flag){
			if($abilities[$ability] ?? false){
				$flags |= $flag;
			}
		}
		return $flags;
	}
}