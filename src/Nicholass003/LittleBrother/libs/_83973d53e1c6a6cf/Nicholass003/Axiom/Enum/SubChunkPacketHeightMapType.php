<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SubChunkPacketHeightMapType : int{
    use PacketIntEnumTrait;

    case NO_DATA = 0;
    case DATA = 1;
    case ALL_TOO_HIGH = 2;
    case ALL_TOO_LOW = 3;
    case ALL_COPIED = 4;
}