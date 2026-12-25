<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum ServerAuthMovementMode : int{
    use PacketIntEnumTrait;

    case LEGACY_CLIENT_AUTHORITATIVE_V1 = 0;
    case CLIENT_AUTHORITATIVE_V2 = 1;
    case SERVER_AUTHORITATIVE_V3 = 2;
}