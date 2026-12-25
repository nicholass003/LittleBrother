<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum UpdateSoftEnumType : int{
    use PacketIntEnumTrait;

    case ADD = 0;
    case REMOVE = 1;
    case SET = 2;
}