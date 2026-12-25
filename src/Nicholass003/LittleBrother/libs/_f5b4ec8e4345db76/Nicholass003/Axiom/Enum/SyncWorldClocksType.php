<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum SyncWorldClocksType : int{
    use PacketIntEnumTrait;

    case SYNC_STATE = 0;
    case INITIALIZE_REGISTRY = 1;
    case ADD_TIME_MARKER = 2;
    case REMOVE_TIME_MARKER = 3;
}