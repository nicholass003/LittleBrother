<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum BossEventType : int{
    use PacketIntEnumTrait;

    case SHOW = 0;
    case REGISTER_PLAYER = 1;
    case HIDE = 2;
    case UNREGISTER_PLAYER = 3;
    case HEALTH_PERCENT = 4;
    case TITLE = 5;
    case PROPERTIES = 6;
    case TEXTURE = 7;
    /** @since v486 */
    case QUERY = 8;
}