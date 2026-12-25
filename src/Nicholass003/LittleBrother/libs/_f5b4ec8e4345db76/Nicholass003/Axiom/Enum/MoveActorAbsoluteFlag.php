<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum MoveActorAbsoluteFlag : int{

    case GROUND = 0x01;
    case TELEPORT = 0x02;
    case FORCE_MOVE_LOCAL_ENTITY = 0x04;
}