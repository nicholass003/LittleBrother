<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Inventory;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\HandSlot;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PredictedResult;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\TriggerType;

final class UseItemTransactionData implements TransactionData{

    public readonly int $clientCooldownState;

    /**
     * @param list<NetworkInventoryAction> $actions
     */
    public function __construct(
        public readonly array $actions,
        public readonly int $actionType,
        /** @since v712 */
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
        /** @since v340 */
        public readonly int $blockRuntimeId,
        /** @since v712 */
        public readonly PredictedResult $clientInteractPrediction,
        int $clientCooldownState = 0,
        /**
         * @since v407
         * @deprecated v431
         */
        public readonly bool $hasItemStackIds = false
    ){
        $this->clientCooldownState = $clientCooldownState;
    }
}