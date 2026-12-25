<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum ResourcePackType : int{
    use PacketIntEnumTrait;

    case INVALID = 0;
    case ADDON = 1;
    case CACHED = 2;
    case COPY_PROTECTED = 3;
    case BEHAVIORS = 4;
    case PERSONA_PIECE = 5;
    case RESOURCES = 6;
    case SKINS = 7;
    case WORLD_TEMPLATE = 8;
}