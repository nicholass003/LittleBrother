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

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeAutoStackRequestAction;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeStackRequestAction;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequestAction;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ItemStackRequestPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;
use Nicholass003\LittleBrother\Convert\Item\RecipeVariants;
use Nicholass003\LittleBrother\Protocol\ProtocolVersion;
use Nicholass003\LittleBrother\Protocol\Translator\RuntimePacketHandler;
use function array_map;
use function assert;

class ItemStackRequestTranslationHandler implements RuntimePacketHandler{

	public function translate(int $protocol, Packet $packet, bool $inbound) : void{
		assert($packet instanceof ItemStackRequestPacket);
		if(!$inbound || $protocol >= ProtocolVersion::ITEM_DESCRIPTORS){
			return;
		}

		$packet->requests = array_map(fn(ItemStackRequest $request) => new ItemStackRequest(
			$request->requestId,
			array_map($this->translateAction(...), $request->actions),
			$request->filterStrings,
			$request->filterStringCause
		), $packet->requests);
	}

	private function translateAction(ItemStackRequestAction $action) : ItemStackRequestAction{
		return match(true){
			$action instanceof CraftRecipeStackRequestAction => new CraftRecipeStackRequestAction(
				RecipeVariants::getServerId($action->recipeId),
				$action->repetitions
			),
			$action instanceof CraftRecipeAutoStackRequestAction => new CraftRecipeAutoStackRequestAction(
				RecipeVariants::getServerId($action->recipeId),
				$action->repetitions,
				$action->repetitions2,
				$action->ingredients
			),
			default => $action
		};
	}
}