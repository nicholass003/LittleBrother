<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum UpdateBlockSyncedType : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case CREATE = 1;
    case DESTROY = 2;
}