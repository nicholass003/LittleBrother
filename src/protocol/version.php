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
		self::BE_1_21_93,
		self::BE_1_21_90,
		self::BE_1_21_80,
		self::BE_1_21_70,
		self::BE_1_21_60,
		self::BE_1_21_50,
		self::BE_1_21_40,
		self::BE_1_21_30,
		self::BE_1_21_20,
		self::BE_1_21_2,
		self::BE_1_21_0,
		self::BE_1_20_80,
		self::BE_1_20_70,
		self::BE_1_20_60,
		self::BE_1_20_50,
		self::BE_1_20_40,
		self::BE_1_20_30,
		self::BE_1_20_10,
		self::BE_1_20_0,
		self::BE_1_19_80,
		self::BE_1_19_70,
		self::BE_1_19_63,
		self::BE_1_19_60,
		self::BE_1_19_50,
		self::BE_1_19_40,
		self::BE_1_19_30,
		self::BE_1_19_21,
		self::BE_1_19_20,
		self::BE_1_19_10,
		self::BE_1_19_0,
		self::BE_1_18_30,
		self::BE_1_18_10,
		self::BE_1_18_0,
		self::BE_1_17_40,
		self::BE_1_17_30,
		self::BE_1_17_10,
		self::BE_1_17_0,
		self::BE_1_16_220,
		self::BE_1_16_210,
		self::BE_1_16_200,
		self::BE_1_16_100,
		self::BE_1_16_20,
		self::BE_1_16_0,
		self::BE_1_14_60,
		self::BE_1_14_0,
		self::BE_1_13_0,
		self::BE_1_12_0,
		self::BE_1_11_0,
		self::BE_1_10_0,
		self::BE_1_9_0,
		self::BE_1_8_0,
		self::BE_1_7_0,
		self::BE_1_6_0,
		self::BE_1_5_0,
		self::BE_1_4_0,
		self::BE_1_2_13,
		self::BE_1_2_10,
		self::BE_1_2_7,
		self::BE_1_2_6,
		self::BE_1_2_5,
		self::BE_1_2_0,
		self::BE_1_1_0,
		self::BE_1_0_7,
		self::BE_1_0_6,
		self::BE_1_0_5,
		self::BE_1_0_4,
		self::BE_1_0_3,
		self::BE_1_0_0,
		self::BE_1_0_0_P,
		self::BE_0_16_0,
		self::BE_0_15_10,
		self::BE_0_15_9,
		self::BE_0_15_4,
		self::BE_0_15_0,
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
		self::BE_1_21_93 => 'v1.21.93',
		self::BE_1_21_90 => 'v1.21.90',
		self::BE_1_21_80 => 'v1.21.80',
		self::BE_1_21_70 => 'v1.21.70',
		self::BE_1_21_60 => 'v1.21.60',
		self::BE_1_21_50 => 'v1.21.50',
		self::BE_1_21_40 => 'v1.21.40',
		self::BE_1_21_30 => 'v1.21.30',
		self::BE_1_21_20 => 'v1.21.20',
		self::BE_1_21_2 => 'v1.21.2',
		self::BE_1_21_0 => 'v1.21.0',
		self::BE_1_20_80 => 'v1.20.80',
		self::BE_1_20_70 => 'v1.20.70',
		self::BE_1_20_60 => 'v1.20.60',
		self::BE_1_20_50 => 'v1.20.50',
		self::BE_1_20_40 => 'v1.20.40',
		self::BE_1_20_30 => 'v1.20.30',
		self::BE_1_20_10 => 'v1.20.10',
		self::BE_1_20_0 => 'v1.20.0',
		self::BE_1_19_80 => 'v1.19.80',
		self::BE_1_19_70 => 'v1.19.70',
		self::BE_1_19_63 => 'v1.19.63',
		self::BE_1_19_60 => 'v1.19.60',
		self::BE_1_19_50 => 'v1.19.50',
		self::BE_1_19_40 => 'v1.19.40',
		self::BE_1_19_30 => 'v1.19.30',
		self::BE_1_19_21 => 'v1.19.21',
		self::BE_1_19_20 => 'v1.19.20',
		self::BE_1_19_10 => 'v1.19.10',
		self::BE_1_19_0 => 'v1.19.0',
		self::BE_1_18_30 => 'v1.18.30',
		self::BE_1_18_10 => 'v1.18.10',
		self::BE_1_18_0 => 'v1.18.0',
		self::BE_1_17_40 => 'v1.17.40',
		self::BE_1_17_30 => 'v1.17.30',
		self::BE_1_17_10 => 'v1.17.10',
		self::BE_1_17_0 => 'v1.17.0',
		self::BE_1_16_220 => 'v1.16.220',
		self::BE_1_16_210 => 'v1.16.210',
		self::BE_1_16_200 => 'v1.16.200',
		self::BE_1_16_100 => 'v1.16.100',
		self::BE_1_16_20 => 'v1.16.20',
		self::BE_1_16_0 => 'v1.16.0',
		self::BE_1_14_60 => 'v1.14.60',
		self::BE_1_14_0 => 'v1.14.0',
		self::BE_1_13_0 => 'v1.13.0',
		self::BE_1_12_0 => 'v1.12.0',
		self::BE_1_11_0 => 'v1.11.0',
		self::BE_1_10_0 => 'v1.10.0',
		self::BE_1_9_0 => 'v1.9.0',
		self::BE_1_8_0 => 'v1.8.0',
		self::BE_1_7_0 => 'v1.7.0',
		self::BE_1_6_0 => 'v1.6.0',
		self::BE_1_5_0 => 'v1.5.0',
		self::BE_1_4_0 => 'v1.4.0',
		self::BE_1_2_13 => 'v1.2.13',
		self::BE_1_2_10 => 'v1.2.10',
		self::BE_1_2_7 => 'v1.2.7',
		self::BE_1_2_6 => 'v1.2.6',
		self::BE_1_2_5 => 'v1.2.5',
		self::BE_1_2_0 => 'v1.2.0',
		self::BE_1_1_0 => 'v1.1.0',
		self::BE_1_0_7 => 'v1.0.7',
		self::BE_1_0_6 => 'v1.0.6',
		self::BE_1_0_5 => 'v1.0.5',
		self::BE_1_0_4 => 'v1.0.4',
		self::BE_1_0_3 => 'v1.0.3',
		self::BE_1_0_0 => 'v1.0.0',
		self::BE_1_0_0_P => 'v1.0.0.1',
		self::BE_0_16_0 => 'v0.16.0',
		self::BE_0_15_10 => 'v0.15.10',
		self::BE_0_15_9 => 'v0.15.9',
		self::BE_0_15_4 => 'v0.15.4',
		self::BE_0_15_0 => 'v0.15.0',
		self::BE_0_14_0_P => 'v0.14.0.7',
		self::BE_0_14_0 => 'v0.14.0.1',
	];

	public const PARENT_PROTOCOLS = [
		self::BE_1_27_0 => self::BE_1_26_70,
		self::BE_1_26_45 => self::BE_1_26_40,
		self::BE_1_21_120_P => self::BE_1_21_120,
		self::BE_1_21_2 => self::BE_1_21_0,
		self::BE_1_19_63 => self::BE_1_19_60,
		self::BE_1_19_21 => self::BE_1_19_20,
		self::BE_1_16_220 => self::BE_1_16_210,
		self::BE_1_14_60 => self::BE_1_14_0,
		self::BE_1_2_7 => self::BE_1_2_10,
		self::BE_1_2_6 => self::BE_1_2_10,
		self::BE_1_2_5 => self::BE_1_2_10,
		self::BE_1_2_0 => self::BE_1_2_10,
		self::BE_1_0_6 => self::BE_1_0_7,
		self::BE_1_0_5 => self::BE_1_0_7,
		self::BE_1_0_4 => self::BE_1_0_7,
		self::BE_1_0_3 => self::BE_1_0_7,
		self::BE_1_0_0 => self::BE_1_0_7,
		self::BE_1_0_0_P => self::BE_1_0_7,
		self::BE_0_15_9 => self::BE_0_15_10,
		self::BE_0_15_4 => self::BE_0_15_10,
		self::BE_0_15_0 => self::BE_0_15_10,
	];

	public const LEGACY_PROTOCOLS = [
		self::BE_0_14_0,
		self::BE_0_14_0_P,
	];

	public const COMPRESSION_ID = self::BE_1_20_60;
	public const SIGN_SIDES = self::BE_1_19_80;
	public const COMMAND_TYPES = self::BE_1_20_70;
	public const XBOX_CERTIFICATE = self::BE_1_20_0;
	public const FLYING_INPUT = self::BE_1_20_30;
	public const NEGATIVE_CHUNK_HEIGHT = self::BE_1_18_0;
	public const SINGLE_VALUE_PALETTE = self::BE_1_17_30;
	public const GCM_ENCRYPTION = self::BE_1_16_210;
	public const ITEM_EXTRA_DATA_LENGTH = self::BE_1_16_220;
	public const ITEM_BLOCK_IDS = self::BE_1_16_220;
	public const BUILT_IN_BLOCK_PALETTE = self::BE_1_16_100;
	public const NBT_BLOCK_PALETTE = self::BE_1_13_0;
	public const MOVEMENT_INPUT = self::BE_1_16_100;
	public const NAMED_SKIN_GEOMETRY = self::BE_1_13_0;
	public const CHUNK_WITHOUT_HEIGHT_MAP = self::BE_1_12_0;
	public const LEVEL_SOUND_EVENT_V2 = self::BE_1_8_0;
	public const SENT_BLOCK_PALETTE = self::BE_1_6_0;
	public const SUB_CLIENT_IDS_IN_HEADER = self::BE_1_6_0;
	public const SPAWN_RESPONSE = self::BE_1_5_0;
	public const CHUNK_WITHOUT_EXTRA_DATA = self::BE_1_4_0;
	public const MULTIPLE_BLOCK_STORAGES = self::BE_1_4_0;
	public const BLOCK_RUNTIME_IDS = self::BE_1_2_13;
	public const CURRENT_PACKETS = self::BE_1_2_0;
	public const EVERYTHING_BATCHED = self::BE_1_1_0;
	public const TITLES = self::BE_1_0_5;
	public const SUB_CHUNKS = self::BE_1_0_0_P;
	public const OWN_ACTOR_ID = self::BE_1_0_0_P;
	public const VARINTS = self::BE_0_16_0;
	public const RESOURCE_PACKS = self::BE_0_16_0;
	public const LEVEL_SOUNDS = self::BE_0_16_0;
	public const SERVER_ITEM_IDS = self::BE_1_16_100;
	public const RAW_DEFLATE = self::BE_1_16_0;
	public const ITEM_STACK_REQUESTS = self::BE_1_16_0;
	public const RECIPE_BLOCKS = self::BE_1_11_0;
	public const ITEM_DAMAGE_TAG = self::BE_1_12_0;
	public const RECIPE_WITHOUT_UUID = self::BE_1_4_0;
	public const POSITIVE_WILDCARD_META = self::BE_1_1_0;
	public const CRAFTING_IN_UI_SLOTS = self::BE_1_13_0;
	public const BLOCK_ACTIONS = self::BE_1_16_210;
	public const JUMP_INPUT = self::BE_1_16_210;
	public const INTERACT_PREDICTION = self::BE_1_21_20;
	public const ITEM_DESCRIPTORS = self::BE_1_19_30;
	public const NETWORK_SETTINGS = self::BE_1_19_30;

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
	public const BE_1_21_93 = 819;
	public const BE_1_21_90 = 818;
	public const BE_1_21_80 = 800;
	public const BE_1_21_70 = 786;
	public const BE_1_21_60 = 776;
	public const BE_1_21_50 = 766;
	public const BE_1_21_40 = 748;
	public const BE_1_21_30 = 729;
	public const BE_1_21_20 = 712;
	public const BE_1_21_2 = 686;
	public const BE_1_21_0 = 685;
	public const BE_1_20_80 = 671;
	public const BE_1_20_70 = 662;
	public const BE_1_20_60 = 649;
	public const BE_1_20_50 = 630;
	public const BE_1_20_40 = 622;
	public const BE_1_20_30 = 618;
	public const BE_1_20_10 = 594;
	public const BE_1_20_0 = 589;
	public const BE_1_19_80 = 582;
	public const BE_1_19_70 = 575;
	public const BE_1_19_63 = 568;
	public const BE_1_19_60 = 567;
	public const BE_1_19_50 = 560;
	public const BE_1_19_40 = 557;
	public const BE_1_19_30 = 554;
	public const BE_1_19_21 = 545;
	public const BE_1_19_20 = 544;
	public const BE_1_19_10 = 534;
	public const BE_1_19_0 = 527;
	public const BE_1_18_30 = 503;
	public const BE_1_18_10 = 486;
	public const BE_1_18_0 = 475;
	public const BE_1_17_40 = 471;
	public const BE_1_17_30 = 465;
	public const BE_1_17_10 = 448;
	public const BE_1_17_0 = 440;
	public const BE_1_16_220 = 431;
	public const BE_1_16_210 = 428;
	public const BE_1_16_200 = 422;
	public const BE_1_16_100 = 419;
	public const BE_1_16_20 = 408;
	public const BE_1_16_0 = 407;
	public const BE_1_14_60 = 390;
	public const BE_1_14_0 = 389;
	public const BE_1_13_0 = 388;
	public const BE_1_12_0 = 361;
	public const BE_1_11_0 = 354;
	public const BE_1_10_0 = 340;
	public const BE_1_9_0 = 332;
	public const BE_1_8_0 = 313;
	public const BE_1_7_0 = 291;
	public const BE_1_6_0 = 282;
	public const BE_1_5_0 = 274;
	public const BE_1_4_0 = 261;
	public const BE_1_2_13 = 223;
	public const BE_1_2_10 = 201;
	public const BE_1_2_7 = 160;
	public const BE_1_2_6 = 150;
	public const BE_1_2_5 = 141;
	public const BE_1_2_0 = 137;
	public const BE_1_1_0 = 113;
	public const BE_1_0_7 = 107;
	public const BE_1_0_6 = 106;
	public const BE_1_0_5 = 105;
	public const BE_1_0_4 = 102;
	public const BE_1_0_3 = 101;
	public const BE_1_0_0 = 100;
	public const BE_1_0_0_P = 92;
	public const BE_0_16_0 = 91;
	public const BE_0_15_10 = 84;
	public const BE_0_15_9 = 83;
	public const BE_0_15_4 = 82;
	public const BE_0_15_0 = 81;

	// Legacy protocol version number
	public const BE_0_14_0 = 41;
	public const BE_0_14_0_P = 45;
}
