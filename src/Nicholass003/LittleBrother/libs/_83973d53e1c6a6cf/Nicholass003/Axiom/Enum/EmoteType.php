<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum EmoteType : int{
    use PacketIntEnumTrait;

    case STANDING = 0;
    case RIDING = 1;
    case LAYING = 2;
}