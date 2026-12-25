<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum EmoteType : int{
    use PacketIntEnumTrait;

    case STANDING = 0;
    case RIDING = 1;
    case LAYING = 2;
}