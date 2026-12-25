<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum CameraAimAssistTargetMode : int{
    use PacketIntEnumTrait;

    case ANGLE = 0;
    case DISTANCE = 1;
}