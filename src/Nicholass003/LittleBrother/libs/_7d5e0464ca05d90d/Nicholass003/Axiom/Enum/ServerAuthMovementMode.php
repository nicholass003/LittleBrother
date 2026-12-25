<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum ServerAuthMovementMode : int{
    use PacketIntEnumTrait;

    case LEGACY_CLIENT_AUTHORITATIVE_V1 = 0;
    case CLIENT_AUTHORITATIVE_V2 = 1;
    case SERVER_AUTHORITATIVE_V3 = 2;
}