<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum CursorItemDragState : int{
    use PacketIntEnumTrait;

    case START = 0;
    case STOP = 1;
}