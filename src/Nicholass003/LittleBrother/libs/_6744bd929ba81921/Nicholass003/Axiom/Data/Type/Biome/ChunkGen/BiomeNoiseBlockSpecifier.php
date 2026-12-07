<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

/** @since v1001 */
class BiomeNoiseBlockSpecifier{

    public function __construct(
        public readonly string $noise,
        public readonly float $threshold,
        public readonly float $min,
        public readonly float $max,
        public readonly int $block
    ){}
}