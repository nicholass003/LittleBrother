<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum LabTableActionType : int{
    use PacketIntEnumTrait;

    case START_COMBINE = 0;
    case START_REACTION = 1;
    case RESET = 2;
}