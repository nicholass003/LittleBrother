<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum CursorItemDragState : int{
    use OrdinalEnumTrait;

    case START = 0;
    case STOP = 1;
}