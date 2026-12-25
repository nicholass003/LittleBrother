<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum AttributeLayerSyncType : int{
    use PacketIntEnumTrait;

    case UPDATE_LAYERS = 0;
    case UPDATE_LAYER_SETTINGS = 1;
    case UPDATE_ENVIRONMENT = 2;
    case REMOVE_ENVIRONMENT = 3;
}