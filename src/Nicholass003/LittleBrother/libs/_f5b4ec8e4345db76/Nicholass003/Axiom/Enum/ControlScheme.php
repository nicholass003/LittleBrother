<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum ControlScheme : int{
    use PacketIntEnumTrait;

    case LOCKED_PLAYER_RELATIVE_STRAFE = 0;
    case CAMERA_RELATIVE = 1;
    case CAMERA_RELATIVE_STRAFE = 2;
    case PLAYER_RELATIVE = 3;
    case PLAYER_RELATIVE_STRAFE = 4;
}