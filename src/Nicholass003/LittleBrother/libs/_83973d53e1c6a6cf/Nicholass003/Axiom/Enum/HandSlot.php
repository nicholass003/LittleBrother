<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum HandSlot : int{
    use PacketIntEnumTrait;

    case MAINHAND = 0;
    case OFFHAND = 1;
}