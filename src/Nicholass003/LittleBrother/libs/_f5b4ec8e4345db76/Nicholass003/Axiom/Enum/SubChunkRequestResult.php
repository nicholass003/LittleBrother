<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum SubChunkRequestResult : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case SUCCESS = 1;
    case NO_SUCH_CHUNK = 2;
    case WRONG_DIMENSION = 3;
    case NULL_PLAYER = 4;
    case Y_INDEX_OUT_OF_BOUNDS = 5;
    case SUCCESS_ALL_AIR = 6;
}