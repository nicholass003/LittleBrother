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

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\IntIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\SmithingTransformRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\SmithingTrimRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\StringIdMetaItemDescriptor;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\CraftingDataPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Convert\Item\ItemTable;
use Nicholass003\LittleBrother\Convert\Item\RecipeVariants;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use function array_map;
use function array_merge;
use function array_values;
use function assert;
use function count;
use function pack;

class CraftingDataTranslationHandler extends RuntimeIdTranslationHandler{

	private const WILDCARD_META = 32767;
	private const OLD_WILDCARD_META = -1;
	private const CRAFTING_TABLE = "crafting_table";
	private const FURNACE = "furnace";

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof CraftingDataPacket);

		$recipes = [];
		$table = $this->itemTables->get($protocol);
		foreach($packet->recipesWithTypeIds as $recipe){
			if(($table !== null && !$this->isKnown($recipe, $table)) || ($protocol < ProtocolVersion::RECIPE_BLOCKS && !$this->isWithoutBlock($recipe))){
				continue;
			}
			foreach($table !== null && $protocol < ProtocolVersion::ITEM_DESCRIPTORS ? RecipeVariants::expand($recipe, $table) : [$recipe] as $variant){
				//the server has the same UUID for all recipes, old clients know a recipe by it
				$uuid = $protocol < ProtocolVersion::RECIPE_WITHOUT_UUID ? pack("x12N", count($recipes) + 1) : null;
				$recipes[] = $this->translateRecipe($variant, $protocol, $inbound, $uuid);
			}
		}
		$packet->recipesWithTypeIds = $recipes;
	}

	private function translateRecipe(RecipeWithTypeId $recipe, int $protocol, bool $inbound, ?string $uuid) : RecipeWithTypeId{
		$table = $this->itemTables->get($protocol);
		$translate = fn(RecipeIngredient $ingredient) : RecipeIngredient => $this->translateIngredient($ingredient, $table, $protocol);
		return match(true){
			$recipe instanceof ShapelessRecipe => new ShapelessRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				array_map($translate, $recipe->inputs),
				$this->translateStacks($recipe->outputs, $protocol, $inbound),
				$uuid ?? $recipe->uuid,
				$recipe->blockName,
				$recipe->priority,
				$recipe->unlockingRequirement,
				$recipe->recipeNetId
			),
			$recipe instanceof ShapedRecipe => new ShapedRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				array_map(static fn(array $row) : array => array_map($translate, $row), $recipe->input),
				$this->translateStacks($recipe->output, $protocol, $inbound),
				$uuid ?? $recipe->uuid,
				$recipe->blockName,
				$recipe->priority,
				$recipe->symmetric,
				$recipe->unlockingRequirement,
				$recipe->recipeNetId
			),
			$recipe instanceof SmithingTransformRecipe => new SmithingTransformRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				$translate($recipe->template),
				$translate($recipe->input),
				$translate($recipe->addition),
				$this->translateItemStack($recipe->output, $protocol, $inbound),
				$recipe->blockName,
				$recipe->recipeNetId
			),
			$recipe instanceof SmithingTrimRecipe => new SmithingTrimRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				$translate($recipe->template),
				$translate($recipe->input),
				$translate($recipe->addition),
				$recipe->blockName,
				$recipe->recipeNetId
			),
			$recipe instanceof FurnaceRecipe => $this->translateFurnaceRecipe($recipe, $protocol, $inbound, $table),
			default => $recipe,
		};
	}

	private function translateFurnaceRecipe(FurnaceRecipe $recipe, int $protocol, bool $inbound, ?ItemTable $table) : FurnaceRecipe{
		[$inputId, $inputMeta] = [$recipe->inputId, $recipe->inputMeta];
		if($table !== null){
			[$inputId, $inputMeta] = $table->translateIngredient($inputId, $inputMeta ?? self::WILDCARD_META);
		}
		return new FurnaceRecipe(
			$recipe->typeId,
			$inputId,
			$inputMeta,
			$this->translateItemStack($recipe->result, $protocol, $inbound),
			$recipe->blockName
		);
	}

	/**
	 * @param list<ItemStack> $stacks
	 * @return list<ItemStack>
	 */
	private function translateStacks(array $stacks, int $protocol, bool $inbound) : array{
		$result = [];
		foreach($stacks as $stack){
			$result[] = $this->translateItemStack($stack, $protocol, $inbound);
		}
		return $result;
	}

	private function translateIngredient(RecipeIngredient $ingredient, ?ItemTable $table, int $protocol) : RecipeIngredient{
		$descriptor = $ingredient->descriptor;
		if($table !== null && $descriptor instanceof StringIdMetaItemDescriptor){
			$serverId = $table->getServerId($descriptor->id);
			if($serverId !== null){
				$descriptor = new IntIdMetaItemDescriptor(...$table->translateIngredient($serverId, $descriptor->meta));
			}
		}
		if($protocol < ProtocolVersion::POSITIVE_WILDCARD_META && $descriptor instanceof IntIdMetaItemDescriptor && $descriptor->meta === self::WILDCARD_META){
			$descriptor = new IntIdMetaItemDescriptor($descriptor->id, self::OLD_WILDCARD_META);
		}
		return $descriptor === $ingredient->descriptor ? $ingredient : new RecipeIngredient($descriptor, $ingredient->count);
	}

	private function isWithoutBlock(RecipeWithTypeId $recipe) : bool{
		return match(true){
			$recipe instanceof ShapelessRecipe, $recipe instanceof ShapedRecipe => $recipe->blockName === self::CRAFTING_TABLE,
			$recipe instanceof FurnaceRecipe => $recipe->blockName === self::FURNACE,
			default => true
		};
	}

	private function isKnown(RecipeWithTypeId $recipe, ItemTable $table) : bool{
		[$ingredients, $results] = match(true){
			$recipe instanceof ShapelessRecipe => [$recipe->inputs, $recipe->outputs],
			$recipe instanceof ShapedRecipe => [array_merge(...array_values($recipe->input)), $recipe->output],
			$recipe instanceof SmithingTransformRecipe => [[$recipe->template, $recipe->input, $recipe->addition], [$recipe->output]],
			$recipe instanceof SmithingTrimRecipe => [[$recipe->template, $recipe->input, $recipe->addition], []],
			$recipe instanceof FurnaceRecipe => [[], [$recipe->result]],
			default => [[], []]
		};
		foreach($ingredients as $ingredient){
			$descriptor = $ingredient->descriptor;
			if($descriptor instanceof StringIdMetaItemDescriptor){
				$serverId = $table->getServerId($descriptor->id);
				if($serverId === null || !$table->isKnown($serverId)){
					return false;
				}
			}
		}
		foreach($results as $stack){
			if(!$table->isKnown($stack->id)){
				return false;
			}
		}
		return !$recipe instanceof FurnaceRecipe || $table->isKnown($recipe->inputId);
	}
}