<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Command;

class CommandParameterRawData{

    public function __construct(
        public readonly string $name,
        public readonly int $typeInfo,
        public readonly bool $optional,
        public readonly int $flags,
    ){}
}