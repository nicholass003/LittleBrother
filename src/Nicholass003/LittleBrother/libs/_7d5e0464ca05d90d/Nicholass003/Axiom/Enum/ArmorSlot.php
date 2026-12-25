<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum ArmorSlot : int{
    use PacketIntEnumTrait;

    case UNKNOWN = -1;
    case HEAD = 0;
    case TORSO = 1;
    case LEGS = 2;
    case FEET = 3;
    /** @since v712 */
    case BODY = 4;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}