<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SoundDataEventType : int{
    use PacketIntEnumTrait;

    case STOP = 0;
    case SET_VOLUME = 1;
    case SET_PITCH = 2;
    case FADE = 3;
    case SEEK_TO = 4;
    case PAUSE = 5;
    case RESUME = 6;
}