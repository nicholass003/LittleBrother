<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum HandSlot : int{
    use PacketIntEnumTrait;

    case MAINHAND = 0;
    case OFFHAND = 1;
}