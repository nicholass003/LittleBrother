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

use pocketmine\crafting\CraftingGrid;
use pocketmine\crafting\CraftingManager;
use pocketmine\crafting\CraftingRecipe;
use pocketmine\item\Item;
use function count;

final class RecipeIndex{

	/** @var array<int, list<CraftingRecipe>> */
	private array $recipes = [];

	private int $indexed = 0;

	public function __construct(
		private CraftingManager $craftingManager
	){}

	/** @return list<CraftingRecipe> */
	public function find(Item $result, CraftingGrid $grid) : array{
		$index = $this->craftingManager->getCraftingRecipeIndex();
		if(count($index) !== $this->indexed){
			$this->indexed = count($index);
			$this->recipes = [];
			foreach($index as $recipe){
				$first = $recipe->getResultsFor($grid)[0] ?? null;
				if($first !== null){
					$this->recipes[$first->getStateId()][] = $recipe;
				}
			}
		}
		return $this->recipes[$result->getStateId()] ?? [];
	}

	public function getCraftingManager() : CraftingManager{
		return $this->craftingManager;
	}
}
