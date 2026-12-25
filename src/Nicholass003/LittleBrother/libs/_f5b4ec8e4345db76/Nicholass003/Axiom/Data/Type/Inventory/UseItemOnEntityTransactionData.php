<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\HandSlot;

final class UseItemOnEntityTransactionData implements TransactionData{

    /**
     * @param list<NetworkInventoryAction> $actions
     */
    public function __construct(
        public readonly array $actions,
        public readonly int $actorRuntimeId,
        public readonly int $actionType,
        public readonly int $hotbarSlot,
        public readonly ItemStackWrapper $itemInHand,
        public readonly Vec3 $playerPosition,
        public readonly Vec3 $clickPosition,
        /** @since v2225 */
        public readonly HandSlot $hand = HandSlot::MAINHAND,
        /**
         * @since v407
         * @deprecated v431
         */
        public readonly bool $hasItemStackIds = false
    ){}
}