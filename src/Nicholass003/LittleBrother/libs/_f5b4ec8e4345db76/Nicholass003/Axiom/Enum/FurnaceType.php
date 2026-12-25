<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum FurnaceType : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case FURNACE = 1;
    case BLAST_FURNACE = 2;
    case SMOKER = 3;
}