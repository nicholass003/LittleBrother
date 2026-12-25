<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum InputMode : int{
    use PacketIntEnumTrait;

    case UNDEFINED = 0;
    case MOUSE_KEYBOARD = 1;
    case TOUCHSCREEN = 2;
    case GAME_PAD = 3;

    /** @deprecated v859 */
    case MOTION_CONTROLLER = 4;

    /** @since v2259 */
    case GAME_PAD_AND_MOUSE = 5;
}