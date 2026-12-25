<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SetScoreboardIdentityType : int{
    use PacketIntEnumTrait;

    case REGISTER_IDENTITY = 0;
    case CLEAR_IDENTITY = 1;
}