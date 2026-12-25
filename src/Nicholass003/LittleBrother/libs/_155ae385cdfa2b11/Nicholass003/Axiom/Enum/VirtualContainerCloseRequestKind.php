<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum VirtualContainerCloseRequestKind : int{
    use PacketIntEnumTrait;

    case REQUEST = 0;
    case CLOSED = 1;
    case CONFIRMED = 2;
}