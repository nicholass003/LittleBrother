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

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelSoundEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelSoundEventV1Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LevelSoundEventV2Packet;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\PacketReplacer;
use function assert;

final class LevelSoundEventReplacer implements PacketReplacer{

	public function replace(int $protocol, Packet $packet) : Packet{
		assert($packet instanceof LevelSoundEventPacket);

		if($protocol >= ProtocolVersion::LEVEL_SOUND_EVENT_V2){
			$result = new LevelSoundEventV2Packet();
			$result->entityType = $packet->entityType->value;
		}else{
			$result = new LevelSoundEventV1Packet();
		}
		$result->sound = $packet->sound;
		$result->position = $packet->position;
		$result->extraData = $packet->extraData;
		$result->isBabyMob = $packet->isBabyMob;
		$result->disableRelativeVolume = $packet->disableRelativeVolume;
		return $result;
	}
}