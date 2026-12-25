<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

class BiomeClimateData{

    public function __construct(
        public readonly float $temperature,
        public readonly float $downfall,
        public readonly float $snowAccumulationMin,
        public readonly float $snowAccumulationMax,
        /** @deprecated v844 */
        public readonly float $redSporeDensity = 0.0,
        /** @deprecated v844 */
        public readonly float $blueSporeDensity = 0.0,
        /** @deprecated v844 */
        public readonly float $ashDensity = 0.0,
        /** @deprecated v844 */
        public readonly float $whiteAshDensity = 0.0
    ){}
}