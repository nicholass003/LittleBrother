<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum DataStoreValueType : int{
    use PacketIntEnumTrait;

    case DOUBLE = 0;
    case BOOL = 1;
    case STRING = 2;
}