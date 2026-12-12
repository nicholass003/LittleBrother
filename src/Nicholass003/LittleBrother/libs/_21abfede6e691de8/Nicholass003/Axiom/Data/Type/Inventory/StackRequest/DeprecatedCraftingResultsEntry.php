<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Recipe\ItemDescriptor;

/**
 * @since v2168
 */
class DeprecatedCraftingResultsEntry{

    public function __construct(
        public readonly ?ItemDescriptor $descriptor,
        public readonly int $count,
        public readonly int $blockRuntimeId,
        public readonly string $rawExtraData
    ){}
}