<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum PredictedResult : int{
    use PacketIntEnumTrait;

    case FAILURE = 0;
    case SUCCESS = 1;
}