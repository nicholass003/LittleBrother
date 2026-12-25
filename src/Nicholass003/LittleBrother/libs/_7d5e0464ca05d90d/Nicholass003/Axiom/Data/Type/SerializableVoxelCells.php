<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

class SerializableVoxelCells{

    public function __construct(
        public readonly int $xSize,
        public readonly int $ySize,
        public readonly int $zSize,
        public readonly array $storage
    ){}
}