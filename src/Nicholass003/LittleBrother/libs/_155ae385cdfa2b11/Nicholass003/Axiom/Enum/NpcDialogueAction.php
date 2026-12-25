<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum NpcDialogueAction : int{
    use PacketIntEnumTrait;

    case OPEN = 0;
    case CLOSE = 1;
}