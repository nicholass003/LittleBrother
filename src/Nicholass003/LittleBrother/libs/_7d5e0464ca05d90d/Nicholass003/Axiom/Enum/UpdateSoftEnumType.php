<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum UpdateSoftEnumType : int{
    use PacketIntEnumTrait;

    case ADD = 0;
    case REMOVE = 1;
    case SET = 2;
}