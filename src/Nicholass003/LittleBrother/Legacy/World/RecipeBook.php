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

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\FurnaceRecipe;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\RecipeEntry;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\ShapelessRecipe;
use pocketmine\crafting\CraftingManager;
use pocketmine\crafting\CraftingRecipe;
use pocketmine\crafting\FurnaceType;
use pocketmine\crafting\ShapedRecipe as ServerShapedRecipe;
use pocketmine\crafting\ShapelessRecipe as ServerShapelessRecipe;
use pocketmine\crafting\ShapelessRecipeType;
use pocketmine\item\Item;
use function array_map;
use function count;
use function implode;
use function md5;


final class RecipeBook{

	/** @var RecipeEntry[]|null */
	private ?array $entries = null;
	/** @var array<string, array{CraftingRecipe, bool}> recipe and whether it needs a crafting table, by id */
	private array $crafting = [];

	public function __construct(private ItemMapper $items, private CraftingManager $manager){}

	/** @return RecipeEntry[] */
	public function entries() : array{
		if($this->entries === null){
			$this->build();
		}
		return $this->entries;
	}

	/** @return array{CraftingRecipe, bool}|null */
	public function find(string $uuid) : ?array{
		$this->entries();
		return $this->crafting[$uuid] ?? null;
	}

	private function build() : void{
		$this->entries = [];
		foreach($this->manager->getShapedRecipes() as $group){
			foreach($group as $recipe){
				$this->shaped($recipe);
			}
		}
		foreach($this->manager->getShapelessRecipes() as $group){
			foreach($group as $recipe){
				$this->shapeless($recipe);
			}
		}
		foreach($this->manager->getFurnaceRecipeManager(FurnaceType::FURNACE)->getAll() as $recipe){
			$input = $this->items->ingredient($recipe->getInput());
			$result = $this->items->toLegacy($recipe->getResult());
			if($input !== null && $result->id !== 0){
				$this->entries[] = new FurnaceRecipe($input->id, $input->damage === -1 ? null : $input->damage, $result);
			}
		}
	}

	private function shaped(ServerShapedRecipe $recipe) : void{
		$results = $this->results($recipe);
		if($results === null){
			return;
		}
		$ingredients = [];
		foreach($recipe->getIngredientMap() as $row){
			foreach($row as $ingredient){
				$legacy = $ingredient === null ? ItemMapper::empty() : $this->items->ingredient($ingredient);
				if($legacy === null){
					return;
				}
				$ingredients[] = $legacy;
			}
		}
		$uuid = $this->uuid("shaped", $ingredients, $results);
		$this->crafting[$uuid] = [$recipe, $recipe->getWidth() > 2 || $recipe->getHeight() > 2];
		$this->entries[] = new ShapedRecipe($recipe->getWidth(), $recipe->getHeight(), $ingredients, $results, $uuid);
	}

	private function shapeless(ServerShapelessRecipe $recipe) : void{
		$results = $this->results($recipe);
		if($results === null || $recipe->getType() !== ShapelessRecipeType::CRAFTING){
			return;
		}
		$ingredients = [];
		foreach($recipe->getIngredientList() as $ingredient){
			$legacy = $this->items->ingredient($ingredient);
			if($legacy === null){
				return;
			}
			$ingredients[] = $legacy;
		}
		$uuid = $this->uuid("shapeless", $ingredients, $results);
		$this->crafting[$uuid] = [$recipe, count($ingredients) > 4];
		$this->entries[] = new ShapelessRecipe($ingredients, $results, $uuid);
	}

	/** @return ItemStack[]|null */
	private function results(CraftingRecipe $recipe) : ?array{
		$results = array_map(fn(Item $item) => $this->items->toLegacy($item), $recipe->getResults());
		foreach($results as $result){
			if($result->id === 0){
				return null;
			}
		}
		return $results === [] ? null : $results;
	}

	/**
	 * @param ItemStack[] $ingredients
	 * @param ItemStack[] $results
	 */
	private function uuid(string $kind, array $ingredients, array $results) : string{
		$describe = fn(ItemStack $item) => "$item->id:$item->damage:$item->count";
		return md5($kind . implode(",", array_map($describe, $ingredients)) . ">" . implode(",", array_map($describe, $results)), true);
	}
}