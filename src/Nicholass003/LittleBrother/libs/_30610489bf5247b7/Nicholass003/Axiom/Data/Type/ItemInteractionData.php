<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;

class ItemInteractionData{

    /**
     * @param list<InventoryTransactionChangedSlotsHack>|null $requestChangedSlots (null = optional absent on the wire since v2225)
     */
    public function __construct(
        public readonly int $requestId,
        public readonly ?array $requestChangedSlots,
        public readonly UseItemTransactionData $transactionData
    ){}
}