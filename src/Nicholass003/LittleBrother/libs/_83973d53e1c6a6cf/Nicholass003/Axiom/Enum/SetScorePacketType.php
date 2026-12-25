<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SetScorePacketType : int{
    use PacketIntEnumTrait;

    case CHANGE = 0;
    case REMOVE = 1;
}