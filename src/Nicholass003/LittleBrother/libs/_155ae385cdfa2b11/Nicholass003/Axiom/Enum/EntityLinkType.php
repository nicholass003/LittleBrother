<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum EntityLinkType : int{
    use PacketIntEnumTrait;

    case REMOVE = 0;
    case RIDER = 1;
    case PASSENGER = 2;
}