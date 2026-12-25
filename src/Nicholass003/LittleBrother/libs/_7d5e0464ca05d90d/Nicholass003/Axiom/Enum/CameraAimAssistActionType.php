<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum CameraAimAssistActionType : int{
    use PacketIntEnumTrait;

    case SET = 0;
    case CLEAR = 1;
}