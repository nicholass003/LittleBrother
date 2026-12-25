<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum SetScoreboardIdentityType : int{
    use PacketIntEnumTrait;

    case REGISTER_IDENTITY = 0;
    case CLEAR_IDENTITY = 1;
}