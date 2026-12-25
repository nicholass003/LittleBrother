<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum UpdateSoftEnumType : int{
    use PacketIntEnumTrait;

    case ADD = 0;
    case REMOVE = 1;
    case SET = 2;
}