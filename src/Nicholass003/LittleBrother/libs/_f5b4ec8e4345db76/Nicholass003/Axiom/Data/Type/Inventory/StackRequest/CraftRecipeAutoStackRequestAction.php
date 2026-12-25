<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ItemStackRequestActionType;

class CraftRecipeAutoStackRequestAction extends ItemStackRequestAction{

    /**
     * @param list<RecipeIngredient> $ingredients
     */
    public function __construct(
        public readonly int $recipeId,
        /** @since v448 */
        public readonly int $repetitions,
        /** @since v712 */
        public readonly int $repetitions2,
        /** @since v557 */
        public readonly array $ingredients
    ){
        parent::__construct(ItemStackRequestActionType::CRAFTING_RECIPE_AUTO);
    }
}