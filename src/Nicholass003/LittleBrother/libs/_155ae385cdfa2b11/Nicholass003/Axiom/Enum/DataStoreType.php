<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum DataStoreType : int{
    use PacketIntEnumTrait;

    case UPDATE = 0;
    case CHANGE = 1;
    case REMOVAL = 2;
}