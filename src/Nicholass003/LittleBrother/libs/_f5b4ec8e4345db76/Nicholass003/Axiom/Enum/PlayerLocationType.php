<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum PlayerLocationType : int{
    use PacketIntEnumTrait;

    case COORDINATES = 0;
    case HIDE = 1;
}