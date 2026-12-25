<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy;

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