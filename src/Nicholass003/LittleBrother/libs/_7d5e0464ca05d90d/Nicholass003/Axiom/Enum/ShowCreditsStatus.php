<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum ShowCreditsStatus : int{
    use PacketIntEnumTrait;

    case START_CREDITS = 0;
    case END_CREDITS = 1;
}