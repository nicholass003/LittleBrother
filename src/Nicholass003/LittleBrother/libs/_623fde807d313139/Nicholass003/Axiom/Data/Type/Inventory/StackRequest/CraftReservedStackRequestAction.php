<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\ItemStackRequestActionType;

/** @since v2225 */
class CraftReservedStackRequestAction extends ItemStackRequestAction{

    public function __construct(
        public readonly string $reservedId,
        public readonly int $numCrafts
    ){
        parent::__construct(ItemStackRequestActionType::CRAFTING_RESERVED);
    }
}