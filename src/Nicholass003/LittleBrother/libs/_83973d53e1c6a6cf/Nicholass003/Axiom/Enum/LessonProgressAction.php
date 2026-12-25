<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum LessonProgressAction : int{
    use PacketIntEnumTrait;

    case START = 0;
    case FINISH = 1;
    case RESTART = 2;
}