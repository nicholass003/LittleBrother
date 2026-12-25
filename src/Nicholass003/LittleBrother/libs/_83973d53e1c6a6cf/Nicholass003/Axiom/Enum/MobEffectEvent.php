<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum MobEffectEvent : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case ADD = 1;
    case MODIFY = 2;
    case REMOVE = 3;
}