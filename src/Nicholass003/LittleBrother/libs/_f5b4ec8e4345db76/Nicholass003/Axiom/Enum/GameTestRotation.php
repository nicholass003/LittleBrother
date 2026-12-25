<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum GameTestRotation : int{
    use PacketIntEnumTrait;

    case ROTATION_0 = 0;
    case ROTATION_90 = 1;
    case ROTATION_180 = 2;
    case ROTATION_270 = 3;
}