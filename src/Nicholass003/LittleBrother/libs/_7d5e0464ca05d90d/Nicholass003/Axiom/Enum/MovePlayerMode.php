<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum MovePlayerMode : int{
    use PacketIntEnumTrait;

    case MODE_NORMAL = 0;
    case MODE_RESET = 1;
    case MODE_TELEPORT = 2;
    case MODE_PITCH = 3;
}