<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum ShowCreditsStatus : int{
    use PacketIntEnumTrait;

    case START_CREDITS = 0;
    case END_CREDITS = 1;
}