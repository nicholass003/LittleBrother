<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum SetScorePacketType : int{
    use PacketIntEnumTrait;

    case CHANGE = 0;
    case REMOVE = 1;
}