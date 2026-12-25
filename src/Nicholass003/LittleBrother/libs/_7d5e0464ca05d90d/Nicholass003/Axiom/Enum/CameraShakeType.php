<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum CameraShakeType : int{
    use PacketIntEnumTrait;

    case POSITIONAL = 0;
    case ROTATIONAL = 1;
}