<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum MapTrackedObjectType : int{
    use PacketIntEnumTrait;

    case ENTITY = 0;
    case BLOCK = 1;
    /** @since v2225 */
    case OTHER = 2;
}