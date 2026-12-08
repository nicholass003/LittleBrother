<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum;

enum LessonProgressAction : int{

    case UNKNOWN = -1;
    case START = 0;
    case FINISH = 1;
    case RESTART = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}