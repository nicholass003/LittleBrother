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

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Skin\SkinImage;
use function intdiv;
use function str_contains;
use function str_repeat;
use function strlen;
use function substr;

final class RawSkin{
	private const WIDE = "Standard_Custom";
	private const SLIM = "Standard_CustomSlim";
	private const SLIM_GEOMETRY = "Slim";

	private const SIZE = 64;
	private const BYTES_PER_PIXEL = 4;
	private const DEFAULT_PIXEL = "\x40\x60\x80\xff";

	private function __construct(){}

	public static function getId(SkinData $skin) : string{
		return str_contains($skin->resourcePatch, self::SLIM_GEOMETRY) ? self::SLIM : self::WIDE;
	}

	public static function getPixels(SkinImage $image) : string{
		if($image->width < self::SIZE || $image->height < intdiv(self::SIZE, 2) || strlen($image->data) !== $image->width * $image->height * self::BYTES_PER_PIXEL){
			return str_repeat(self::DEFAULT_PIXEL, self::SIZE * self::SIZE);
		}
		$step = intdiv($image->width, self::SIZE);
		$height = $image->height >= $image->width ? self::SIZE : intdiv(self::SIZE, 2);
		if($step === 1 && $image->height === $height){
			return $image->data;
		}
		$result = "";
		for($y = 0; $y < $height; $y++){
			for($x = 0; $x < self::SIZE; $x++){
				$result .= substr($image->data, ($y * $step * $image->width + $x * $step) * self::BYTES_PER_PIXEL, self::BYTES_PER_PIXEL);
			}
		}
		return $result;
	}
}