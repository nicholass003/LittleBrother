<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum GameRuleType : int{
    use PacketIntEnumTrait;

    case NULL = 0;
    case BOOL = 1;
    case INT = 2;
    case FLOAT = 3;
}