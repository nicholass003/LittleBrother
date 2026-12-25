<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ItemStackRequestActionType;

class DeprecatedCraftingResultsStackRequestAction extends ItemStackRequestAction{

    /**
     * @param list<ItemStack> $results
     * @param list<DeprecatedCraftingResultsEntry>|null $entries
     */
    public function __construct(
        public readonly array $results,
        public readonly int $iterations,
        public readonly ?array $entries = null
        ){
        parent::__construct(ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING);
    }
}