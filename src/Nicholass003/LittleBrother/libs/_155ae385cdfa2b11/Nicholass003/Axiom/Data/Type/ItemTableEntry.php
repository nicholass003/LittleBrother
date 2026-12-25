<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

/** @deprecated v776 */
class ItemTableEntry{

    public function __construct(
        public readonly string $stringId,
        public readonly int $numericId,
        /** @since v419 */
        public readonly bool $componentBased
    ){}
}