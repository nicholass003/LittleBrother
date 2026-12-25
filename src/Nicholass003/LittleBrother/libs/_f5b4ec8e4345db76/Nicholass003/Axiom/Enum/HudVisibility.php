<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum HudVisibility : int{
    use PacketIntEnumTrait;

    case HIDE = 0;
    case RESET = 1;
}