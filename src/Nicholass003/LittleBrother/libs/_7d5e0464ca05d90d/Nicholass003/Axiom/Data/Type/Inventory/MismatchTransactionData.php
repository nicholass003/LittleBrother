<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory;

final class MismatchTransactionData implements TransactionData{

    /** @var list<NetworkInventoryAction> */
    public readonly array $actions;

    public function __construct(
        /**
         * @since v407
         * @deprecated v431
         */
        public readonly bool $hasItemStackIds = false
    ){
        $this->actions = [];
    }
}