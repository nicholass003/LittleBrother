<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum GameRuleType : int{
    use PacketIntEnumTrait;

    case NULL = 0;
    case BOOL = 1;
    case INT = 2;
    case FLOAT = 3;
}