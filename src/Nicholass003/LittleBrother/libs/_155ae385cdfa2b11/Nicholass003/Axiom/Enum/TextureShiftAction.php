<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum TextureShiftAction : int{
    use PacketIntEnumTrait;

    case INVALID = 0;
    case INITIALIZE = 1;
    case START = 2;
    case SET_ENABLED = 3;
    case SYNC = 4;
}