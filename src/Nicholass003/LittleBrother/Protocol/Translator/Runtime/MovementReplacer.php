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

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Common\BitSet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\PlayerAuthInputData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec2;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\InputMode;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\PlayerAuthInputFlag;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\PlayMode;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerAuthInputPacket;
use Nicholass003\LittleBrother\Protocol\Translator\PacketReplacer;
use function assert;

final class MovementReplacer implements PacketReplacer{

	public function replace(int $protocol, Packet $packet) : Packet{
		assert($packet instanceof MovePlayerPacket);

		$zero = new Vec3(0.0, 0.0, 0.0);
		$result = new PlayerAuthInputPacket();
		$result->input = new PlayerAuthInputData(
			position: $packet->position,
			pitch: $packet->pitch,
			yaw: $packet->yaw,
			headYaw: $packet->headYaw,
			moveVecX: 0.0,
			moveVecZ: 0.0,
			inputFlags: new BitSet(PlayerAuthInputFlag::NUMBER_OF_FLAGS->value, [0, 0]),
			inputMode: InputMode::MOUSE_KEYBOARD,
			playMode: PlayMode::NORMAL,
			interactionMode: 0,
			interactRotation: new Vec2($packet->pitch, $packet->yaw),
			tick: 0,
			delta: $zero,
			itemInteractionData: null,
			itemStackRequest: null,
			blockActions: null,
			vehicleInfo: null,
			analogMoveVecX: 0.0,
			analogMoveVecZ: 0.0,
			cameraOrientation: $zero,
			rawMove: new Vec2(0.0, 0.0)
		);
		return $result;
	}
}