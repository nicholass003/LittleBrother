<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Command;

class ChainedSubCommandValueRawData{

    public function __construct(
        public readonly int $nameIndex,
        public readonly int $type,
    ){}
}