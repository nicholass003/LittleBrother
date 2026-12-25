<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class FurnaceRecipe implements RecipeEntry{

    public function __construct(
        public readonly int $input,
        public readonly ?int $damage,
        public readonly ItemStack $result
    ){}
}