<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum VirtualContainerCloseCause : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case USER_CLOSED = 1;
    case SERVER_REQUESTED = 2;
    case USER_BUSY = 3;
    case CLIENT_NOT_READY = 4;
    case INVALID_CONTENTS = 5;
    case UI_CREATION_FAILED = 6;
    case UI_CANCELLED = 7;
}