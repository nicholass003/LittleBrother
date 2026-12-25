<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum SetScorePacketType : int{
    use PacketIntEnumTrait;

    case CHANGE = 0;
    case REMOVE = 1;
}