<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum;

enum MapTrackedObjectType : int{

    case UNKNOWN = -1;
    case ENTITY = 0;
    case BLOCK = 1;
    /** @since v2225 */
    case OTHER = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}