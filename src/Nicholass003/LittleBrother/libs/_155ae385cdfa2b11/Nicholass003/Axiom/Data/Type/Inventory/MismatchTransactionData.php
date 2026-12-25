<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory;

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