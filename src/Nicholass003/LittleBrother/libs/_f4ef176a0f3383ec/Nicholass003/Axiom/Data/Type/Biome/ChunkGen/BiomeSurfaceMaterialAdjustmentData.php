<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

class BiomeSurfaceMaterialAdjustmentData{

    /**
     * @param list<BiomeElementData> $adjustments
     */
    public function __construct(
        public readonly array $adjustments,
    ){}
}