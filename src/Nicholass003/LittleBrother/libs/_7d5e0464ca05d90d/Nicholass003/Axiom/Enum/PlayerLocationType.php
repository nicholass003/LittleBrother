<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum PlayerLocationType : int{
    use PacketIntEnumTrait;

    case COORDINATES = 0;
    case HIDE = 1;
}