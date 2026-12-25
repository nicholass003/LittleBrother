<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum CursorItemDragState : int{
    use PacketIntEnumTrait;

    case START = 0;
    case STOP = 1;
}