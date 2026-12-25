<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum VirtualContainerCloseRequestKind : int{
    use PacketIntEnumTrait;

    case REQUEST = 0;
    case CLOSED = 1;
    case CONFIRMED = 2;
}