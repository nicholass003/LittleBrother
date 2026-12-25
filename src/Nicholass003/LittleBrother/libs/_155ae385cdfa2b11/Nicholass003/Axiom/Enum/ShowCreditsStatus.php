<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum ShowCreditsStatus : int{
    use PacketIntEnumTrait;

    case START_CREDITS = 0;
    case END_CREDITS = 1;
}