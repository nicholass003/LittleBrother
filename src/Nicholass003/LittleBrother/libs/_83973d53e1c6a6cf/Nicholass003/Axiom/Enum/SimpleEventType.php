<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum SimpleEventType : int{
    use PacketIntEnumTrait;

    case UNKNOWN = 0;
    case TYPE_ENABLE_COMMANDS = 1;
    case TYPE_DISABLE_COMMANDS = 2;
    case TYPE_UNLOCK_WORLD_TEMPLATE_SETTINGS = 3;
}