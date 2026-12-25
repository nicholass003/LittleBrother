<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum GraphicsMode : int{
    use PacketIntEnumTrait;

    case SIMPLE = 0;
    case FANCY = 1;
    case ADVANCED = 2;
    case RAY_TRACED = 3;
}