<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum NpcDialogueAction : int{
    use PacketIntEnumTrait;

    case OPEN = 0;
    case CLOSE = 1;
}