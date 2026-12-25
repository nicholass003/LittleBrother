<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

class ItemTypeEntry{

    public function __construct(
        public readonly string $stringId,
        /** @since v776 */
        public readonly int $numericId,
        /** @since v776 */
        public readonly bool $componentBased,
        /** @since v776 */
        public readonly int $version,
        public readonly string $componentNbt
    ){}
}