<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum PositionTrackingAction : int{
    use PacketIntEnumTrait;

    case UPDATE = 0;
    case DESTROY = 1;
    case NOT_FOUND = 2;
}