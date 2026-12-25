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

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;
use function array_merge;
use function get_object_vars;
use function str_contains;

abstract class SkinTranslationHandler implements RuntimePacketHandler{

	/** First protocol on which a skin without geometry data is written as "{}", older ones expect an empty string. */
	private const FIRST_PROTOCOL_WITH_EMPTY_OBJECT_GEOMETRY = 2168;

	private const NEW_GEOMETRY_FORMAT = '"minecraft:geometry"';

	/**
	 * Older clients do not draw a player whose skin carries "{}" as geometry data.
	 */
	protected function translateSkin(SkinData $skin, int $protocol) : SkinData{
		if($protocol < ProtocolVersion::NAMED_SKIN_GEOMETRY && str_contains($skin->geometryData, self::NEW_GEOMETRY_FORMAT)){
			return new SkinData(...array_merge(get_object_vars($skin), ["geometryData" => ""]));
		}
		if($protocol >= self::FIRST_PROTOCOL_WITH_EMPTY_OBJECT_GEOMETRY || $skin->geometryData !== "{}"){
			return $skin;
		}

		return new SkinData(...array_merge(get_object_vars($skin), ["geometryData" => ""]));
	}
}