<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum NpcRequestType : int{
    use PacketIntEnumTrait;

    case SET_ACTIONS = 0;
    case EXECUTE_ACTION = 1;
    case EXECUTE_CLOSING_COMMANDS = 2;
    case SET_NAME = 3;
    case SET_SKIN = 4;
    case SET_INTERACTION_TEXT = 5;
    case EXECUTE_OPENING_COMMANDS = 6;
}