<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum SimpleEventType : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case TYPE_ENABLE_COMMANDS = 1;
    case TYPE_DISABLE_COMMANDS = 2;
    case TYPE_UNLOCK_WORLD_TEMPLATE_SETTINGS = 3;
}