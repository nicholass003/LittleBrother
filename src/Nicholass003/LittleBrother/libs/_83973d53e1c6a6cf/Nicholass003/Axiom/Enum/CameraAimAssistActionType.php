<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum CameraAimAssistActionType : int{
    use PacketIntEnumTrait;

    case SET = 0;
    case CLEAR = 1;
}