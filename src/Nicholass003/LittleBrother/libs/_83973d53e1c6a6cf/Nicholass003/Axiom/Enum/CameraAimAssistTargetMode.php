<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum CameraAimAssistTargetMode : int{
    use PacketIntEnumTrait;

    case ANGLE = 0;
    case DISTANCE = 1;
}