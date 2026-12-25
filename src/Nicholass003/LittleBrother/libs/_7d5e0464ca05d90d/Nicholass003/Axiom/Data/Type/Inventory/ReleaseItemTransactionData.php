<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\HandSlot;

final class ReleaseItemTransactionData implements TransactionData{

    /**
     * @param list<NetworkInventoryAction> $actions
     */
    public function __construct(
        public readonly array $actions,
        public readonly int $actionType,
        public readonly int $hotbarSlot,
        public readonly ItemStackWrapper $itemInHand,
        public readonly Vec3 $headPosition,
        /** @since v2225 */
        public readonly HandSlot $hand = HandSlot::MAINHAND,
        /**
         * @since v407
         * @deprecated v431
         */
        public readonly bool $hasItemStackIds = false
    ){}
}