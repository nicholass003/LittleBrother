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

namespace Nicholass003\LittleBrother\Legacy\World;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\MetaWildcardRecipeIngredient;
use pocketmine\crafting\RecipeIngredient;
use pocketmine\crafting\TagWildcardRecipeIngredient;
use pocketmine\data\bedrock\ItemTagToIdMap;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\world\format\io\GlobalItemDataHandlers;
use function array_key_exists;
use function count;
use function min;

final class ItemMapper{
	private const ITEM_IDS = [
		256, 257, 258, 259, 260, 261, 262, 263, 264, 265, 266, 267, 268, 269, 270, 271, 272, 273, 274, 275, 276, 277,
		278, 279, 280, 281, 282, 283, 284, 285, 286, 287, 288, 289, 290, 291, 292, 293, 294, 295, 296, 297, 298, 299,
		300, 301, 302, 303, 304, 305, 306, 307, 308, 309, 310, 311, 312, 313, 314, 315, 316, 317, 318, 319, 320, 321,
		322, 323, 324, 325, 328, 329, 330, 331, 332, 333, 334, 336, 337, 338, 339, 340, 341, 344, 345, 346, 347, 348,
		349, 350, 351, 352, 353, 354, 355, 357, 359, 360, 361, 362, 363, 364, 365, 366, 367, 369, 370, 371, 372, 373,
		374, 375, 376, 377, 378, 379, 382, 383, 384, 388, 390, 391, 392, 393, 394, 396, 397, 400, 403, 405, 406, 411,
		412, 413, 414, 415, 438, 456, 457, 458, 459
	];

	private const MAX_COUNT = 255;
	private const ANY_DAMAGE = -1;

	/** @var array<string, array{int, int}> "name:meta" of the server => [ID, damage] */
	private array $typed = [];
	/** @var array<string, array{int, int}> name of the server => [ID, damage], whatever the meta */
	private array $named = [];
	/** @var array<int, array{int, int, Item, string}>|null */
	private ?array $catalogue = null;
	/** @var array<string, ItemStack|null> */
	private array $ingredients = [];

	public function __construct(private BlockMapper $blocks){
		$upgrader = GlobalItemDataHandlers::getUpgrader();
		foreach(self::ITEM_IDS as $id){
			for($meta = 0; $meta < 16; ++$meta){
				try{
					$data = $upgrader->upgradeItemTypeDataInt($id, $meta, 1, null)->getTypeData();
				}catch(\Throwable){
					continue;
				}
				$this->typed[$data->getName() . ":" . $data->getMeta()] ??= [$id, $meta];
				$this->named[$data->getName()] ??= [$id, $meta];
			}
		}
	}

	/**
	 * The item 0.14 shows for an ingredient: the kind that fits most, with any damage when several
	 * damages fit. Null when 0.14 has nothing that fits.
	 */
	public function ingredient(RecipeIngredient $ingredient) : ?ItemStack{
		$key = (string) $ingredient;
		if(!array_key_exists($key, $this->ingredients)){
			$this->ingredients[$key] = $this->resolve($ingredient);
		}
		return $this->ingredients[$key];
	}

	private function resolve(RecipeIngredient $ingredient) : ?ItemStack{
		if($ingredient instanceof ExactRecipeIngredient){
			$exact = $this->toLegacy($ingredient->getItem());
			return $exact->id === 0 ? null : new ItemStack($exact->id, 1, $exact->damage, "");
		}
		$fits = [];
		foreach($this->catalogue() as [$id, $meta, $item, $name]){
			if(self::accepts($ingredient, $item, $name)){
				$fits[$id][] = $meta;
			}
		}
		if($fits === []){
			return null;
		}
		$best = null;
		foreach($fits as $id => $metas){
			if($best === null || count($metas) > count($fits[$best])){
				$best = $id;
			}
		}
		return new ItemStack($best, 1, count($fits[$best]) > 1 ? self::ANY_DAMAGE : $fits[$best][0], "");
	}

	//what the ingredients do for each item is asking for its name, which is done once for the catalogue
	private static function accepts(RecipeIngredient $ingredient, Item $item, string $name) : bool{
		return match(true){
			$ingredient instanceof MetaWildcardRecipeIngredient => $ingredient->getItemId() === $name,
			$ingredient instanceof TagWildcardRecipeIngredient => ItemTagToIdMap::getInstance()->tagContainsId($ingredient->getTagName(), $name),
			default => $ingredient->accepts($item)
		};
	}

	/** @return array<int, array{int, int, Item, string}> every item and block 0.14 knows, as the server sees it */
	private function catalogue() : array{
		if($this->catalogue !== null){
			return $this->catalogue;
		}
		$this->catalogue = [];
		$upgrader = GlobalItemDataHandlers::getUpgrader();
		$deserializer = GlobalItemDataHandlers::getDeserializer();
		foreach([...self::ITEM_IDS, ...BlockMapper::LEGACY_IDS] as $id){
			for($meta = 0; $meta < 16; ++$meta){
				try{
					$item = $deserializer->deserializeStack($upgrader->upgradeItemTypeDataInt($id, $meta, 1, null));
				}catch(\Throwable){
					continue;
				}
				if(!$item->isNull()){
					$this->catalogue[] = [$id, $meta, $item, GlobalItemDataHandlers::getSerializer()->serializeType($item)->getName()];
				}
			}
		}
		return $this->catalogue;
	}

	public static function empty() : ItemStack{
		return new ItemStack(0, 0, 0, "");
	}

	public function toLegacy(Item $item) : ItemStack{
		if($item->isNull()){
			return self::empty();
		}
		$count = min($item->getCount(), self::MAX_COUNT);
		try{
			$data = GlobalItemDataHandlers::getSerializer()->serializeType($item);
			$found = $this->typed[$data->getName() . ":" . $data->getMeta()] ?? $this->named[$data->getName()] ?? null;
		}catch(\Throwable){
			$found = null;
		}
		if($found !== null){
			//tools and armour carry their wear in the damage
			return new ItemStack($found[0], $count, $item instanceof Durable ? $item->getDamage() : $found[1], "");
		}
		if($item instanceof ItemBlock){
			$mapped = $this->blocks->map($item->getBlock()->getStateId());
			if($mapped !== BlockMapper::AIR){
				return new ItemStack($mapped >> 4, $count, $mapped & 0x0f, "");
			}
		}
		return self::empty();
	}
}