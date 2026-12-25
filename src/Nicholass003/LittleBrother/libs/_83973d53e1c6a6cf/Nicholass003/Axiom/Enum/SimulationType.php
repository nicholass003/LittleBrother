<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SimulationType : int{
    use PacketIntEnumTrait;

    case GAME = 0;
    case EDITOR = 1;
    case TEST = 2;
    case INVALID = 3;
}