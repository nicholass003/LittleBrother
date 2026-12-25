<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

class SerializableVoxelCells{

    public function __construct(
        public readonly int $xSize,
        public readonly int $ySize,
        public readonly int $zSize,
        public readonly array $storage
    ){}
}