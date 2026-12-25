<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SyncWorldClocksType : int{
    use PacketIntEnumTrait;

    case SYNC_STATE = 0;
    case INITIALIZE_REGISTRY = 1;
    case ADD_TIME_MARKER = 2;
    case REMOVE_TIME_MARKER = 3;
}