<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum CursorItemDragState : int{
    use OrdinalEnumTrait;

    case START = 0;
    case STOP = 1;
}