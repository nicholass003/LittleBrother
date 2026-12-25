<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum CursorItemDragState : int{
    use PacketIntEnumTrait;

    case START = 0;
    case STOP = 1;
}