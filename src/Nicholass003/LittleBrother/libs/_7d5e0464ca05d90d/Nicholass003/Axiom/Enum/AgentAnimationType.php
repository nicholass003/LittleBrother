<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum AgentAnimationType : int{
    use PacketIntEnumTrait;

    case ARM_SWING = 0;
    case SHRUG = 1;
}