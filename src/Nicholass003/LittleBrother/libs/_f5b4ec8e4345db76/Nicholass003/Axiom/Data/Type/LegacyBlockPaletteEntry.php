<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

/** @deprecated v388 */
class LegacyBlockPaletteEntry{

    public function __construct(
        public readonly string $name,
        public readonly int $meta,
        /** @since v361 */
        public readonly int $legacyId
    ){}
}