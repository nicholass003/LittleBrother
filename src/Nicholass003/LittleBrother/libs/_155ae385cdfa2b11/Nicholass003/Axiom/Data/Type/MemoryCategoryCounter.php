<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

class MemoryCategoryCounter{

    public function __construct(
        public readonly int $category,
        public readonly int $bytes
    ){}
}