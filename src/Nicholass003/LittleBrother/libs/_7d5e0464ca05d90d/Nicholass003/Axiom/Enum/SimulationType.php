<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum SimulationType : int{
    use PacketIntEnumTrait;

    case GAME = 0;
    case EDITOR = 1;
    case TEST = 2;
    case INVALID = 3;
}