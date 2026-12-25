<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum TriggerType : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case PLAYER_INPUT = 1;
    case SIMULATION_TICK = 2;
}