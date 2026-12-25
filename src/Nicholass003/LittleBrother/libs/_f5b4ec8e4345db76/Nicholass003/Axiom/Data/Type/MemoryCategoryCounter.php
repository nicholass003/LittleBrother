<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

class MemoryCategoryCounter{

    public function __construct(
        public readonly int $category,
        public readonly int $bytes
    ){}
}