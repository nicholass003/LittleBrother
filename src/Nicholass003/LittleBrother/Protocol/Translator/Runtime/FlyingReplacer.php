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

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayerAction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\RequestAbilityType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\AdventureSettingsPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PlayerActionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\RequestAbilityPacket;
use Nicholass003\LittleBrother\Protocol\Translator\PacketReplacer;

final class FlyingReplacer implements PacketReplacer{

	public function replace(int $protocol, Packet $packet) : ?Packet{
		$flying = match(true){
			$packet instanceof AdventureSettingsPacket => ($packet->flags & AbilitiesReplacer::FLAG_FLYING) !== 0,
			$packet instanceof RequestAbilityPacket && $packet->abilityId === RequestAbilityType::FLYING => (bool) $packet->abilityValue,
			default => null
		};
		if($flying === null){
			return null;
		}

		$result = new PlayerActionPacket();
		$result->actorRuntimeId = 0;
		$result->action = ($flying ? PlayerAction::START_FLYING : PlayerAction::STOP_FLYING)->value;
		$result->blockPosition = $result->resultPosition = new BlockPosition(0, 0, 0);
		$result->face = 0;
		return $result;
	}
}