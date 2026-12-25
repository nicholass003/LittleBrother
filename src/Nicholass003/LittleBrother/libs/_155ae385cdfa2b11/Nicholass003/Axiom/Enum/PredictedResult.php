<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum PredictedResult : int{
    use PacketIntEnumTrait;

    case FAILURE = 0;
    case SUCCESS = 1;
}