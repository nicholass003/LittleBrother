<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

/** @since v975 */
class BiomeNoiseGradientSurfaceData{

    /**
     * @param list<int>   $nonReplaceableBlocks
     * @param list<int|BiomeNoiseBlockSpecifier> $gradientBlocks block ids before v1001
     * @param list<float> $amplitudes
     */
    public function __construct(
        public readonly array $nonReplaceableBlocks,
        public readonly array $gradientBlocks,
        public readonly string $noiseSeed,
        public readonly int $firstOctave,
        public readonly array $amplitudes
    ){}
}