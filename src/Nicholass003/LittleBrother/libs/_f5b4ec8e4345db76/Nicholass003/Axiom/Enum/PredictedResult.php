<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum PredictedResult : int{
    use PacketIntEnumTrait;

    case FAILURE = 0;
    case SUCCESS = 1;
}