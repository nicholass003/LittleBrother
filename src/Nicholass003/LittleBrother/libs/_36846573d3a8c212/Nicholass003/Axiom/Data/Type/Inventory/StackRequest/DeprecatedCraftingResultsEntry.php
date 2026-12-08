<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Recipe\ItemDescriptor;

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