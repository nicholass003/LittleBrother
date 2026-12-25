<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum CameraAimAssistTargetMode : int{
    use PacketIntEnumTrait;

    case ANGLE = 0;
    case DISTANCE = 1;
}