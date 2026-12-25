<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Recipe;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RecipeType;

final class MultiRecipe extends RecipeWithTypeId{

    public function __construct(
        RecipeType $typeId,
        public readonly string $recipeId,
        /** @since v407 */
        public readonly int $recipeNetId
    ){
        parent::__construct($typeId);
    }
}