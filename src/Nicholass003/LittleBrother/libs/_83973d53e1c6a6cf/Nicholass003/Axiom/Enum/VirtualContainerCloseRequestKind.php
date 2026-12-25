<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum VirtualContainerCloseRequestKind : int{
    use PacketIntEnumTrait;

    case REQUEST = 0;
    case CLOSED = 1;
    case CONFIRMED = 2;
}