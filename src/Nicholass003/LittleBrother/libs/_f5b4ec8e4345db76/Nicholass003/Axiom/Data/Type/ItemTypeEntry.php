<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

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