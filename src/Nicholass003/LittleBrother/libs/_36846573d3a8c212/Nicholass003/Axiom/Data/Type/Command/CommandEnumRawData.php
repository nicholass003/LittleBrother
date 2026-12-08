<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Command;

class CommandEnumRawData{

    /** @param list<int> $valueIndexes */
    public function __construct(
        public readonly string $name,
        public readonly array $valueIndexes,
    ){}
}