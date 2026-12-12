<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\ItemStackRequestActionType;

class DeprecatedCraftingResultsStackRequestAction extends ItemStackRequestAction{

    /**
     * @param list<ItemStack>                           $results used before v2168
     * @param list<DeprecatedCraftingResultsEntry>|null $entries used since v2168
     */
    public function __construct(
        public readonly array $results,
        public readonly int $iterations,
        public readonly ?array $entries = null
        ){
        parent::__construct(ItemStackRequestActionType::CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING);
    }
}