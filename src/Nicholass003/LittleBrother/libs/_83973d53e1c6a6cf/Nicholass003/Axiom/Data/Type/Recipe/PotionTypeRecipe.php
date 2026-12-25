<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe;

final class PotionTypeRecipe{

    public function __construct(
        /** @since v407 */
        public readonly int $inputItemId,
        public readonly int $inputItemMeta,
        public readonly int $ingredientItemId,
        /** @since v407 */
        public readonly int $ingredientItemMeta,
        /** @since v407 */
        public readonly int $outputItemId,
        public readonly int $outputItemMeta
    ){}
}