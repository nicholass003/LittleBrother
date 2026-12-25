<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum RequestAbilityValueType : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case BOOL = 1;
    case FLOAT = 2;
}