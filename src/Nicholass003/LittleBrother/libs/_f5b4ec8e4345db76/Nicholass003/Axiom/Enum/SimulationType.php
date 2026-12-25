<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum SimulationType : int{
    use PacketIntEnumTrait;

    case GAME = 0;
    case EDITOR = 1;
    case TEST = 2;
    case INVALID = 3;
}