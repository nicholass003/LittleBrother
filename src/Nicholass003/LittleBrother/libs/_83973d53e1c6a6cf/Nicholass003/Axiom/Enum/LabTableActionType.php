<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum LabTableActionType : int{
    use PacketIntEnumTrait;

    case START_COMBINE = 0;
    case START_REACTION = 1;
    case RESET = 2;
}