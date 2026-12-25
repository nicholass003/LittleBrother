<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum AgentAnimationType : int{
    use PacketIntEnumTrait;

    case ARM_SWING = 0;
    case SHRUG = 1;
}