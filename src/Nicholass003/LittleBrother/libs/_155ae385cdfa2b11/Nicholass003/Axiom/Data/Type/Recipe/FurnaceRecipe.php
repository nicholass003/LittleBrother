<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\RecipeType;

final class FurnaceRecipe extends RecipeWithTypeId{

    public function __construct(
        RecipeType $typeId,
        public readonly int $inputId,
        public readonly ?int $inputMeta,
        public readonly ItemStack $result,
        /** @since v354 */
        public readonly string $blockName
    ){
        parent::__construct($typeId);
    }
}