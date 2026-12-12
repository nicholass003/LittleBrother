<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum CursorItemDragState : int{
    use OrdinalEnumTrait;

    case START = 0;
    case STOP = 1;
}