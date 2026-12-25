<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum LessonProgressAction : int{
    use PacketIntEnumTrait;

    case START = 0;
    case FINISH = 1;
    case RESTART = 2;
}