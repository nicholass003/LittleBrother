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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\IntIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\TagItemDescriptor;
use pocketmine\data\bedrock\ItemTagToIdMap;
use function array_map;
use function array_merge;
use function array_values;
use function count;

final class RecipeVariants{
	private const WILDCARD_META = 32767;
	private const VARIANT_SIZE = 1_000_000;

	private function __construct(){}

	public static function getServerId(int $recipeNetId) : int{
		return $recipeNetId % self::VARIANT_SIZE;
	}

	/** @return list<RecipeWithTypeId> */
	public static function expand(RecipeWithTypeId $recipe, ItemTable $table) : array{
		$ingredients = match(true){
			$recipe instanceof ShapelessRecipe => $recipe->inputs,
			$recipe instanceof ShapedRecipe => array_merge(...array_values($recipe->input)),
			default => []
		};
		$choices = [[]];
		foreach($ingredients as $ingredient){
			$descriptor = $ingredient->descriptor;
			if(!$descriptor instanceof TagItemDescriptor || isset($choices[0][$descriptor->tag])){
				continue;
			}
			$next = [];
			foreach($choices as $choice){
				foreach(self::getItems($descriptor->tag, $table) as $item){
					$next[] = $choice + [$descriptor->tag => $item];
				}
			}
			if($next === []){
				return []; //the client has no item of the tag
			}
			$choices = $next;
		}
		if($choices === [[]]){
			return [$recipe];
		}

		$recipes = [];
		foreach($choices as $variant => $choice){
			$recipes[] = self::createVariant($recipe, $variant, $choice);
		}
		return $recipes;
	}

	/** @return list<IntIdMetaItemDescriptor> */
	private static function getItems(string $tag, ItemTable $table) : array{
		$metas = [];
		foreach(ItemTagToIdMap::getInstance()->getIdsForTag($tag) as $name){
			$serverId = $table->getServerId($name);
			if($serverId === null || !$table->isKnown($serverId)){
				continue;
			}
			[$id, $meta] = $table->translateIngredient($serverId, self::WILDCARD_META);
			$metas[$id][$meta] = $meta;
		}
		$items = [];
		foreach($metas as $id => $idMetas){
			//the variants of one item, like the colors of wool, can be mixed
			$items[] = new IntIdMetaItemDescriptor($id, count($idMetas) === 1 ? array_values($idMetas)[0] : self::WILDCARD_META);
		}
		return $items;
	}

	/** @param array<string, IntIdMetaItemDescriptor> $choice */
	private static function createVariant(RecipeWithTypeId $recipe, int $variant, array $choice) : RecipeWithTypeId{
		$replace = static fn(RecipeIngredient $ingredient) : RecipeIngredient => $ingredient->descriptor instanceof TagItemDescriptor ?
			new RecipeIngredient($choice[$ingredient->descriptor->tag], $ingredient->count) :
			$ingredient;
		$suffix = $variant === 0 ? "" : "_$variant";

		return match(true){
			$recipe instanceof ShapelessRecipe => new ShapelessRecipe(
				$recipe->typeId,
				$recipe->recipeId . $suffix,
				array_map($replace, $recipe->inputs),
				$recipe->outputs,
				$recipe->uuid,
				$recipe->blockName,
				$recipe->priority,
				$recipe->unlockingRequirement,
				$recipe->recipeNetId + $variant * self::VARIANT_SIZE
			),
			$recipe instanceof ShapedRecipe => new ShapedRecipe(
				$recipe->typeId,
				$recipe->recipeId . $suffix,
				array_map(static fn(array $row) : array => array_map($replace, $row), $recipe->input),
				$recipe->output,
				$recipe->uuid,
				$recipe->blockName,
				$recipe->priority,
				$recipe->symmetric,
				$recipe->unlockingRequirement,
				$recipe->recipeNetId + $variant * self::VARIANT_SIZE
			),
			default => $recipe
		};
	}
}