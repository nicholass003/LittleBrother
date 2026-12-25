<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum GameRuleType : int{
    use PacketIntEnumTrait;

    case NULL = 0;
    case BOOL = 1;
    case INT = 2;
    case FLOAT = 3;
}