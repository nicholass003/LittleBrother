<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum LessonProgressAction : int{
    use PacketIntEnumTrait;

    case START = 0;
    case FINISH = 1;
    case RESTART = 2;
}