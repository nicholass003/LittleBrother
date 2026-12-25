<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum CameraAimAssistActionType : int{
    use PacketIntEnumTrait;

    case SET = 0;
    case CLEAR = 1;
}