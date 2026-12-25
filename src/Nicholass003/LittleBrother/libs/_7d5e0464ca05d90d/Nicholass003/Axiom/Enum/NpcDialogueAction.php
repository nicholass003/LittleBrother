<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum NpcDialogueAction : int{
    use PacketIntEnumTrait;

    case OPEN = 0;
    case CLOSE = 1;
}