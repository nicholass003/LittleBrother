<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum InteractAction : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case INTERACT = 1;
    case DAMAGE = 2;
    case LEAVE_VEHICLE = 3;
    case MOUSEOVER = 4;
    case NPC_OPEN = 5;
    case OPEN_INVENTORY = 6;
}