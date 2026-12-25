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

namespace Nicholass003\LittleBrother\Auth;

use function base64_decode;
use function base64_encode;
use function is_array;
use function is_string;
use function json_encode;
use function strlen;
use const JSON_THROW_ON_ERROR;

final class ClientDataUpgrader{

	private const DEFAULT_GEOMETRY = "geometry.humanoid.custom";
	private const IMAGE_SIZES = [
		8192 => [64, 32],
		16384 => [64, 64],
		32768 => [128, 64],
		65536 => [128, 128]
	];
	private const TEXT_FIELDS = ["DeviceId", "DeviceModel", "GameVersion", "LanguageCode", "PlatformOfflineId", "PlatformOnlineId", "ServerAddress", "ThirdPartyName"];
	private const NUMBER_FIELDS = ["ClientRandomId", "CurrentInputMode", "DefaultInputMode", "DeviceOS", "GuiScale", "UIProfile"];

	/**
	 * @param array<string, mixed> $claims
	 */
	public static function upgrade(array &$claims) : void{
		if(!isset($claims["SkinResourcePatch"])){
			self::upgradeNamedGeometry($claims);
		}
		$claims["SkinGeometryDataEngineVersion"] ??= base64_encode("0.0.0");
		$claims["FilterProfanity"] ??= false;
		$claims["ClientEditorConnectionIntent"] ??= 0;
		$claims["ClientIsEditorCapable"] ??= false;
		$claims["ProfileHash"] ??= "";
		$claims["GraphicsMode"] ??= 0;
		$claims["MaxViewDistance"] ??= 0;
		$claims["MemoryTier"] ??= 0;
		$claims["PlatformType"] ??= 0;
		$claims["CompatibleWithClientSideChunkGen"] ??= false;
		$claims["TrustedSkin"] ??= false;
		$claims["SelfSignedId"] ??= "";
		$claims["SkinAnimationData"] ??= $claims["AnimationData"] ?? "";
		$claims["ArmSize"] ??= "wide";
		$claims["SkinColor"] ??= "#0";
		$claims["PersonaPieces"] ??= [];
		$claims["PieceTintColors"] ??= [];
		if(is_array($claims["AnimatedImageData"] ?? null)){
			foreach($claims["AnimatedImageData"] as $key => $animation){
				if(is_array($animation)){
					$claims["AnimatedImageData"][$key]["AnimationExpression"] ??= 0;
				}
			}
		}
		foreach(self::TEXT_FIELDS as $field){
			$claims[$field] ??= "";
		}
		foreach(self::NUMBER_FIELDS as $field){
			$claims[$field] ??= 0;
		}
	}

	/**
	 * @param array<string, mixed> $claims
	 */
	private static function upgradeNamedGeometry(array &$claims) : void{
		$name = $claims["SkinGeometryName"] ?? "";
		$claims["SkinResourcePatch"] = base64_encode(json_encode(["geometry" => ["default" => $name !== "" ? $name : self::DEFAULT_GEOMETRY]], JSON_THROW_ON_ERROR));
		$claims["SkinGeometryData"] ??= $claims["SkinGeometry"] ?? "";
		$claims["CapeData"] ??= "";
		foreach(["SkinData" => "SkinImage", "CapeData" => "CapeImage"] as $data => $image){
			$size = is_string($claims[$data] ?? null) ? strlen(base64_decode($claims[$data], true) ?: "") : 0;
			[$claims[$image . "Width"], $claims[$image . "Height"]] = self::IMAGE_SIZES[$size] ?? [0, 0];
		}
		$claims["CapeId"] ??= "";
		$claims["AnimatedImageData"] ??= [];
		$claims["PremiumSkin"] ??= false;
		$claims["PersonaSkin"] ??= false;
		$claims["CapeOnClassicSkin"] ??= false;
	}
}
