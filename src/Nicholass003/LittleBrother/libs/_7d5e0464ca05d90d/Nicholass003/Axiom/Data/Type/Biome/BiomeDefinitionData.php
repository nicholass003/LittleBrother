<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Biome;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Biome\ChunkGen\BiomeDefinitionChunkGenData;

class BiomeDefinitionData{

    /**
     * @param list<int>|null $tagIndexes
     */
    public function __construct(
        public readonly int $nameIndex,
        public readonly int $id,
        public readonly float $temperature,
        public readonly float $downfall,
        /** @since v844 */
        public readonly float $foliageSnow,
        public readonly float $depth,
        public readonly float $scale,
        public readonly int $mapWaterColor, // ARGB
        public readonly bool $hasRain,
        public readonly ?array $tagIndexes,
        public readonly ?BiomeDefinitionChunkGenData $chunkGenData,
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