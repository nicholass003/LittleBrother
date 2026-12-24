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

namespace Nicholass003\LittleBrother\Convert\Block;

use pocketmine\block\tile\Sign;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use function str_contains;

final class SignTextTranslator{

	private const TEXT_TAGS = [Sign::TAG_TEXT_BLOB, Sign::TAG_TEXT_COLOR, Sign::TAG_GLOWING_TEXT];

	private function __construct(){}

	public static function serverToClient(string $tiles) : string{
		if(!str_contains($tiles, Sign::TAG_FRONT_TEXT)){
			return $tiles;
		}
		$serializer = new NetworkNbtSerializer();
		$roots = $serializer->readMultiple($tiles);
		foreach($roots as $root){
			$tile = $root->mustGetCompoundTag();
			$text = $tile->getCompoundTag(Sign::TAG_FRONT_TEXT);
			if($text === null){
				continue;
			}
			self::copyText($text, $tile);
			$tile->setByte(Sign::TAG_LEGACY_BUG_RESOLVE, 1); //otherwise the client ignores the glowing text
		}
		return $serializer->writeMultiple($roots);
	}

	public static function clientToServer(string $tile) : string{
		$serializer = new NetworkNbtSerializer();
		$nbt = $serializer->read($tile)->mustGetCompoundTag();
		if($nbt->getTag(Sign::TAG_TEXT_BLOB) === null || $nbt->getTag(Sign::TAG_FRONT_TEXT) !== null){
			return $tile;
		}
		$text = CompoundTag::create();
		self::copyText($nbt, $text);
		$nbt->setTag(Sign::TAG_FRONT_TEXT, $text);
		return $serializer->write(new TreeRoot($nbt));
	}

	private static function copyText(CompoundTag $from, CompoundTag $to) : void{
		foreach(self::TEXT_TAGS as $name){
			$tag = $from->getTag($name);
			if($tag !== null){
				$to->setTag($name, clone $tag);
			}
		}
	}
}
