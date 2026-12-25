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

namespace Nicholass003\LittleBrother\Convert\Item;

use Nicholass003\Axiom\Data\Type\ItemStack;
use pmmp\encoding\LE;
use pocketmine\nbt\LittleEndianNbtSerializer;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\TreeRoot;
use function strlen;
use function substr;

//below 1.12 the damage of a tool is its meta, later clients and the server have it in the NBT
final class ItemDamage{

	private const TAG_DAMAGE = "Damage";
	private const WITHOUT_NBT = "\x00\x00";
	private const WITH_NBT = "\xff\xff\x01";
	private const MAX_META = 0x7fff;

	public static function toMeta(ItemStack $stack) : ItemStack{
		[$nbt, $rest] = self::split($stack->rawExtraData);
		$damage = $nbt?->getTag(self::TAG_DAMAGE);
		if($nbt === null || !$damage instanceof IntTag || $damage->getValue() < 0 || $damage->getValue() > self::MAX_META){
			return $stack;
		}
		$nbt->removeTag(self::TAG_DAMAGE);
		return self::create($stack, $damage->getValue(), $nbt, $rest);
	}

	public static function toTag(ItemStack $stack) : ItemStack{
		if($stack->meta <= 0){
			return $stack;
		}
		[$nbt, $rest] = self::split($stack->rawExtraData);
		return self::create($stack, 0, ($nbt ?? CompoundTag::create())->setInt(self::TAG_DAMAGE, $stack->meta), $rest);
	}

	/** @return array{CompoundTag|null, string} */
	private static function split(string $extraData) : array{
		if(strlen($extraData) < strlen(self::WITHOUT_NBT)){
			return [null, ""];
		}
		if(LE::unpackSignedShort(substr($extraData, 0, strlen(self::WITHOUT_NBT))) === 0){
			return [null, substr($extraData, strlen(self::WITHOUT_NBT))];
		}
		$offset = strlen(self::WITH_NBT);
		$nbt = (new LittleEndianNbtSerializer())->read($extraData, $offset)->mustGetCompoundTag();
		return [$nbt, substr($extraData, $offset)];
	}

	private static function create(ItemStack $stack, int $meta, CompoundTag $nbt, string $rest) : ItemStack{
		return new ItemStack(
			$stack->id,
			$meta,
			$stack->count,
			$stack->blockRuntimeId,
			($nbt->count() === 0 ? self::WITHOUT_NBT : self::WITH_NBT . (new LittleEndianNbtSerializer())->write(new TreeRoot($nbt))) . $rest
		);
	}
}
