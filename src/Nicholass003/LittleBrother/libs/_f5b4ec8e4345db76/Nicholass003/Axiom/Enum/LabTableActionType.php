<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum LabTableActionType : int{
    use PacketIntEnumTrait;

    case START_COMBINE = 0;
    case START_REACTION = 1;
    case RESET = 2;
}