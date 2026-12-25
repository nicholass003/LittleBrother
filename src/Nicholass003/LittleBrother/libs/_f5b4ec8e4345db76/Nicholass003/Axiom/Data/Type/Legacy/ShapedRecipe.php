<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class ShapedRecipe implements RecipeEntry{

    /**
     * @param ItemStack[] $ingredients
     * @param ItemStack[] $results
     */
    public function __construct(
        public readonly int $width,
        public readonly int $height,
        public readonly array $ingredients,
        public readonly array $results,
        public readonly string $uuid
    ){}
}