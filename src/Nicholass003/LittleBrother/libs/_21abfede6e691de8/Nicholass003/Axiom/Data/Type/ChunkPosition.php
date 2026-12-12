<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type;

class ChunkPosition{

    public function __construct(
        public readonly int $x,
        public readonly int $z
    ){}
}