<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum UnlockedRecipesType : int{
    use PacketIntEnumTrait;

    case EMPTY = 0;
    case INITIALLY_UNLOCKED = 1;
    case NEWLY_UNLOCKED = 2;
    case REMOVE = 3;
    case REMOVE_ALL = 4;
}