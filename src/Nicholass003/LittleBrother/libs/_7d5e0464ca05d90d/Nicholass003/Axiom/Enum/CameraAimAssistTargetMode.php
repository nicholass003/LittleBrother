<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum CameraAimAssistTargetMode : int{
    use PacketIntEnumTrait;

    case ANGLE = 0;
    case DISTANCE = 1;
}