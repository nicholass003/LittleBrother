<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum PositionTrackingAction : int{
    use PacketIntEnumTrait;

    case UPDATE = 0;
    case DESTROY = 1;
    case NOT_FOUND = 2;
}