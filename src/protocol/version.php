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

namespace Nicholass003\LittleBrother\Protocol;

final class ProtocolVersion{
	public const SUPPORTED_PROTOCOLS = [
		self::BE_1_27_0,
		self::BE_1_26_70,
		self::BE_1_26_60,
		self::BE_1_26_50,
		self::BE_1_26_45,
		self::BE_1_26_40,
		self::BE_1_26_30,
		self::BE_1_26_20,
		self::BE_1_26_10,
		self::BE_1_26_0,
		self::BE_1_21_130,
		self::BE_1_21_120,
		self::BE_1_21_120_P,
		self::BE_1_21_110,
		self::BE_1_21_100,
		self::BE_0_14_0_P,
		self::BE_0_14_0,
	];

	public const MINECRAFT_VERSIONS = [
		self::BE_1_27_0 => 'v1.27.0',
		self::BE_1_26_70 => 'v1.26.70',
		self::BE_1_26_60 => 'v1.26.60',
		self::BE_1_26_50 => 'v1.26.50',
		self::BE_1_26_45 => 'v1.26.45',
		self::BE_1_26_40 => 'v1.26.40',
		self::BE_1_26_30 => 'v1.26.30',
		self::BE_1_26_20 => 'v1.26.20',
		self::BE_1_26_10 => 'v1.26.10',
		self::BE_1_26_0 => 'v1.26.0',
		self::BE_1_21_130 => 'v1.21.130',
		self::BE_1_21_120_P => 'v1.21.120',
		self::BE_1_21_120 => 'v1.21.124',
		self::BE_1_21_110 => 'v1.21.110',
		self::BE_1_21_100 => 'v1.21.100',
		self::BE_0_14_0_P => 'v0.14.0.7',
		self::BE_0_14_0 => 'v0.14.0.1',
	];

	public const PARENT_PROTOCOLS = [
		self::BE_1_27_0 => self::BE_1_26_70,
		self::BE_1_26_45 => self::BE_1_26_40,
		self::BE_1_21_120_P => self::BE_1_21_120,
	];

	public const LEGACY_PROTOCOLS = [
		self::BE_0_14_0,
		self::BE_0_14_0_P,
	];

	// Protocol version number
	public const BE_1_27_0 = 2272;
	public const BE_1_26_70 = 2259;
	public const BE_1_26_60 = 2225;
	public const BE_1_26_50 = 2193;
	public const BE_1_26_45 = 2169;
	public const BE_1_26_40 = 2168;
	public const BE_1_26_30 = 1001;
	public const BE_1_26_20 = 975;
	public const BE_1_26_10 = 944;
	public const BE_1_26_0 = 924;
	public const BE_1_21_130 = 898;
	public const BE_1_21_120 = 860;
	public const BE_1_21_120_P = 859;
	public const BE_1_21_110 = 844;
	public const BE_1_21_100 = 827;

	// Legacy protocol version number
	public const BE_0_14_0 = 41;
	public const BE_0_14_0_P = 45;
}
