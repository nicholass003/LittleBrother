<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum CameraShakeAction : int{
    use PacketIntEnumTrait;

    case ADD = 0;
    case STOP = 1;
}