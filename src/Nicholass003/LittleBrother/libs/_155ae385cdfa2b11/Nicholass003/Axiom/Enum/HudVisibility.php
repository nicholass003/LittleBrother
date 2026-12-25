<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum HudVisibility : int{
    use PacketIntEnumTrait;

    case HIDE = 0;
    case RESET = 1;
}