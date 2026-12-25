<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum MapTrackedObjectType : int{
    use PacketIntEnumTrait;

    case ENTITY = 0;
    case BLOCK = 1;
    /** @since v2225 */
    case OTHER = 2;
}