<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

/** @since v975 */
class BiomeNoiseGradientSurfaceData{

    /**
     * @param list<int> $nonReplaceableBlocks
     * @param list<int|BiomeNoiseBlockSpecifier> $gradientBlocks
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