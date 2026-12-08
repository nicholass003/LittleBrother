<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class ShapelessRecipe implements RecipeEntry{

    /**
     * @param ItemStack[] $ingredients
     * @param ItemStack[] $results
     */
    public function __construct(
        public readonly array $ingredients,
        public readonly array $results,
        public readonly string $uuid
    ){}
}