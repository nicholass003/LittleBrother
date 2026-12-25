<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum FurnaceType : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case FURNACE = 1;
    case BLAST_FURNACE = 2;
    case SMOKER = 3;
}