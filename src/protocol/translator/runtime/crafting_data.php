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

use Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\Axiom\Data\Type\Recipe\FurnaceRecipe;
use Nicholass003\Axiom\Data\Type\Recipe\RecipeWithTypeId;
use Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\Axiom\Data\Type\Recipe\SmithingTransformRecipe;
use Nicholass003\Axiom\Packet\CraftingDataPacket;
use Nicholass003\Axiom\Packet\Packet;
use function assert;

class CraftingDataTranslationHandler extends RuntimeIdTranslationHandler{

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof CraftingDataPacket);

		$recipes = [];
		foreach($packet->recipesWithTypeIds as $recipe){
			$recipes[] = $this->translateRecipe($recipe, $protocol, $inbound);
		}
		$packet->recipesWithTypeIds = $recipes;
	}

	private function translateRecipe(RecipeWithTypeId $recipe, int $protocol, bool $inbound) : RecipeWithTypeId{
		return match(true){
			$recipe instanceof ShapelessRecipe => new ShapelessRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				$recipe->inputs,
				$this->translateStacks($recipe->outputs, $protocol, $inbound),
				$recipe->uuid,
				$recipe->blockName,
				$recipe->priority,
				$recipe->unlockingRequirement,
				$recipe->recipeNetId
			),
			$recipe instanceof ShapedRecipe => new ShapedRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				$recipe->input,
				$this->translateStacks($recipe->output, $protocol, $inbound),
				$recipe->uuid,
				$recipe->blockName,
				$recipe->priority,
				$recipe->symmetric,
				$recipe->unlockingRequirement,
				$recipe->recipeNetId
			),
			$recipe instanceof SmithingTransformRecipe => new SmithingTransformRecipe(
				$recipe->typeId,
				$recipe->recipeId,
				$recipe->template,
				$recipe->input,
				$recipe->addition,
				$this->translateStack($recipe->output, $protocol, $inbound),
				$recipe->blockName,
				$recipe->recipeNetId
			),
			$recipe instanceof FurnaceRecipe => new FurnaceRecipe(
				$recipe->typeId,
				$recipe->inputId,
				$recipe->inputMeta,
				$this->translateStack($recipe->result, $protocol, $inbound),
				$recipe->blockName
			),
			default => $recipe,
		};
	}

	/**
	 * @param list<ItemStack> $stacks
	 * @return list<ItemStack>
	 */
	private function translateStacks(array $stacks, int $protocol, bool $inbound) : array{
		$result = [];
		foreach($stacks as $stack){
			$result[] = $this->translateStack($stack, $protocol, $inbound);
		}
		return $result;
	}

	private function translateStack(ItemStack $stack, int $protocol, bool $inbound) : ItemStack{
		return new ItemStack(
			$stack->id,
			$stack->meta,
			$stack->count,
			$this->translateBlockId($stack->blockRuntimeId, $protocol, $inbound),
			$stack->rawExtraData
		);
	}
}
