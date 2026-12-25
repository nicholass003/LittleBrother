<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

/** @deprecated v388 */
class LegacyBlockPaletteEntry{

    public function __construct(
        public readonly string $name,
        public readonly int $meta,
        /** @since v361 */
        public readonly int $legacyId
    ){}
}