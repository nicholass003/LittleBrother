<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum GameMode : int{
    use PacketIntEnumTrait;

    case UNKNOWN = -1;
    case SURVIVAL = 0;
    case CREATIVE = 1;
    case ADVENTURE = 2;
    case SURVIVAL_VIEWER = 3;
    case CREATIVE_VIEWER = 4;
    case DEFAULT = 5;
    case SPECTATOR = 6;
}