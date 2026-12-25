<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum DataStoreType : int{
    use PacketIntEnumTrait;

    case UPDATE = 0;
    case CHANGE = 1;
    case REMOVAL = 2;
}