<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum;

enum UpdateSoftEnumType : int{

    case UNKNOWN = -1;
    case ADD = 0;
    case REMOVE = 1;
    case SET = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}