<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum DataStoreValueType : int{
    use PacketIntEnumTrait;

    case DOUBLE = 0;
    case BOOL = 1;
    case STRING = 2;
}