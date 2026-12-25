<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum PlayerLocationType : int{
    use PacketIntEnumTrait;

    case COORDINATES = 0;
    case HIDE = 1;
}