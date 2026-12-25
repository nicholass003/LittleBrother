<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum HandSlot : int{
    use PacketIntEnumTrait;

    case MAINHAND = 0;
    case OFFHAND = 1;
}