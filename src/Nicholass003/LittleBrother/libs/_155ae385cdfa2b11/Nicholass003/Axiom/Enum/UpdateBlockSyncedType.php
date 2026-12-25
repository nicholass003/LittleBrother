<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum UpdateBlockSyncedType : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case CREATE = 1;
    case DESTROY = 2;
}