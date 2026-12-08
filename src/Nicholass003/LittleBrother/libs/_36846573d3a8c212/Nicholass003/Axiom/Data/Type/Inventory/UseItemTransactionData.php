<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Inventory;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\HandSlot;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\PredictedResult;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\TriggerType;

final class UseItemTransactionData implements TransactionData{

    public readonly int $clientCooldownState;

    /**
     * @param list<NetworkInventoryAction> $actions
     */
    public function __construct(
        public readonly array $actions,
        public readonly int $actionType,
        public readonly TriggerType $triggerType,
        public readonly BlockPosition $blockPosition,
        public readonly int $face,
        public readonly int $hotbarSlot,
        /** @since v2193 */
        public readonly HandSlot $hand,
        /** @since v2193 */
        public readonly ?ItemStackWrapper $itemInHand,
        public readonly Vec3 $playerPosition,
        public readonly Vec3 $clickPosition,
        public readonly int $blockRuntimeId,
        public readonly PredictedResult $clientInteractPrediction,
        int $clientCooldownState = 0
    ){
        $this->clientCooldownState = $clientCooldownState;
    }
}