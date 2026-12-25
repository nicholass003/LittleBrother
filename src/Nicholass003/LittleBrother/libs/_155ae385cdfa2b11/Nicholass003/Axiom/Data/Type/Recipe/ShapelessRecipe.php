<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\RecipeType;

final class ShapelessRecipe extends RecipeWithTypeId{

    /**
     * @param list<RecipeIngredient> $inputs
     * @param list<ItemStack> $outputs
     */
    public function __construct(
        RecipeType $typeId,
        /** @since v361 */
        public readonly string $recipeId,
        public readonly array $inputs,
        public readonly array $outputs,
        public readonly string $uuid,
        /** @since v354 */
        public readonly string $blockName,
        /** @since v361 */
        public readonly int $priority,
        /** @since v685 */
        public readonly ?RecipeUnlockingRequirement $unlockingRequirement,
        /** @since v407 */
        public readonly int $recipeNetId
    ){
        parent::__construct($typeId);
    }
}