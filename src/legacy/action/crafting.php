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

namespace Nicholass003\LittleBrother\Legacy\Action;

use Nicholass003\Axiom\Packet\Legacy\CraftingEventPacket;
use Nicholass003\LittleBrother\Legacy\Session\Connection;
use Nicholass003\LittleBrother\Legacy\View\InventoryView;
use Nicholass003\LittleBrother\Legacy\World\ItemMapper;
use Nicholass003\LittleBrother\Legacy\World\RecipeBook;
use pocketmine\block\inventory\CraftingTableInventory;
use pocketmine\crafting\RecipeIngredient;
use pocketmine\item\Item;
use pocketmine\player\Player;
use function array_fill;

//the client names a recipe, the server finds its ingredients in the inventory of the player
final class Crafting{

	public function __construct(private RecipeBook $recipes, private ItemMapper $items){}

	public function craft(Connection $connection, Player $player, CraftingEventPacket $packet) : void{
		$found = $this->recipes->find($packet->id);
		$window = $packet->windowId;
		$open = $window === 0 || ($connection->container !== null && $connection->container["window"] === $window);
		if($found === null || !$open || ($found[1] && !($player->getCurrentWindow() instanceof CraftingTableInventory))){
			$connection->resyncInventory = true;
			return;
		}
		[$recipe] = $found;
		$results = $recipe->getResults();
		$wanted = $packet->output[0] ?? null;
		$first = $results[0] ?? null;
		if($wanted === null || $first === null || !InventoryView::same($this->items->toLegacy($first), $wanted)){
			$connection->resyncInventory = true;
			return;
		}

		$inventory = $player->getInventory();
		$used = array_fill(0, $inventory->getSize(), 0);
		foreach($recipe->getIngredientList() as $ingredient){
			$slot = $this->slotFor($inventory->getContents(), $used, $ingredient);
			if($slot === null){
				$connection->resyncInventory = true;
				return;
			}
			++$used[$slot];
		}
		foreach($used as $slot => $count){
			if($count > 0){
				$item = $inventory->getItem($slot);
				$inventory->setItem($slot, $item->setCount($item->getCount() - $count));
			}
		}
		foreach($inventory->addItem(...$results) as $left){
			$player->dropItem($left);
		}
	}

	/**
	 * @param Item[] $contents
	 * @param int[]  $used
	 */
	private function slotFor(array $contents, array $used, RecipeIngredient $ingredient) : ?int{
		foreach($contents as $slot => $item){
			if($item->getCount() - $used[$slot] >= 1 && $ingredient->accepts($item)){
				return $slot;
			}
		}
		return null;
	}
}
