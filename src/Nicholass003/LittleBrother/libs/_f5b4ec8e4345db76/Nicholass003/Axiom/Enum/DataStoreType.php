<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum DataStoreType : int{
    use PacketIntEnumTrait;

    case UPDATE = 0;
    case CHANGE = 1;
    case REMOVAL = 2;
}