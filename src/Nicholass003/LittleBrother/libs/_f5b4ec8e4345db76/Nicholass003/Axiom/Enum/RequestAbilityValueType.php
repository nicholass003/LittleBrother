<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum RequestAbilityValueType : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case BOOL = 1;
    case FLOAT = 2;
}