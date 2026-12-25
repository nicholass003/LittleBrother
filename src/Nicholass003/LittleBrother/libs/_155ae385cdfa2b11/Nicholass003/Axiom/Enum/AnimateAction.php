<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum AnimateAction : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case SWING_ARM = 1;
    case WAKE_UP = 3;
    case CRITICAL_HIT = 4;
    case MAGIC_CRITICAL_HIT = 5;

    /** @deprecated v898 */
    case ROW_RIGHT = 128;
    /** @deprecated v898 */
    case ROW_LEFT = 129;
}