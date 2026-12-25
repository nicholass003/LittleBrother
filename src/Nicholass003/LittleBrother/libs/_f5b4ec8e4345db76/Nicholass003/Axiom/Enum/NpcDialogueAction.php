<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum NpcDialogueAction : int{
    use PacketIntEnumTrait;

    case OPEN = 0;
    case CLOSE = 1;
}