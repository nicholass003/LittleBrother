<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\RecipeType;

final class ShapedRecipe extends RecipeWithTypeId{

    /**
     * @param list<list<RecipeIngredient>> $input
     * @param list<ItemStack> $output
     */
    public function __construct(
        RecipeType $typeId,
        /** @since v361 */
        public readonly string $recipeId,
        public readonly array $input,
        public readonly array $output,
        public readonly string $uuid,
        /** @since v354 */
        public readonly string $blockName,
        /** @since v361 */
        public readonly int $priority,
        /** @since v671 */
        public readonly bool $symmetric,
        /** @since v685 */
        public readonly ?RecipeUnlockingRequirement $unlockingRequirement,
        /** @since v407 */
        public readonly int $recipeNetId
    ){
        parent::__construct($typeId);
    }
}