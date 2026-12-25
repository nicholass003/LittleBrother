<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum CameraShakeType : int{
    use PacketIntEnumTrait;

    case POSITIONAL = 0;
    case ROTATIONAL = 1;
}