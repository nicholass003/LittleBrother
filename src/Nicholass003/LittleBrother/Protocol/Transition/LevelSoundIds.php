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

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LevelSoundType;
use Nicholass003\LittleBrother\Convert\ShiftedIds;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use function array_map;
use function range;

final class LevelSoundIds{
	private const LATER_IN_CURRENT = [176, 175, 174, 173, 128, 100, 99, 98, 97, 96, 95, 94, 72, 71, 43, 38];
	private const SHULKER_BOX_SOUNDS = [63, 62];

	private ShiftedIds $ids;

	public function __construct(){
		$addedIn = static fn(int $protocol, array $ids) : array => array_map(static fn(int $id) : array => [$protocol, $id, ShiftedIds::ADDED], $ids);
		$this->ids = new ShiftedIds([
			...$addedIn(ProtocolVersion::BE_1_2_5, self::LATER_IN_CURRENT),
			...$addedIn(ProtocolVersion::BE_1_2_0, [...range(102, 90), ...range(57, 54), 3]),
			...$addedIn(ProtocolVersion::BE_1_1_0, self::SHULKER_BOX_SOUNDS)
		], [
			ProtocolVersion::BE_1_1_0 => 105,
			ProtocolVersion::BE_0_16_0 => 93
		]);
	}

	public function get(int $protocol, LevelSoundType $sound) : ?int{
		$id = $sound->toOrdinal();
		return $id >= 0 ? $this->ids->serverToClient($protocol, $id) : null;
	}
}