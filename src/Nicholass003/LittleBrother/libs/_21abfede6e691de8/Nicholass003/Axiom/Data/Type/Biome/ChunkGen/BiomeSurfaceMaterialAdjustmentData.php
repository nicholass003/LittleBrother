<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

class BiomeSurfaceMaterialAdjustmentData{

    /**
     * @param list<BiomeElementData> $adjustments
     */
    public function __construct(
        public readonly array $adjustments,
    ){}
}