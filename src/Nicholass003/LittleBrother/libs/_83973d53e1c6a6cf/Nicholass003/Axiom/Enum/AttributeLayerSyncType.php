<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum AttributeLayerSyncType : int{
    use PacketIntEnumTrait;

    case UPDATE_LAYERS = 0;
    case UPDATE_LAYER_SETTINGS = 1;
    case UPDATE_ENVIRONMENT = 2;
    case REMOVE_ENVIRONMENT = 3;
}