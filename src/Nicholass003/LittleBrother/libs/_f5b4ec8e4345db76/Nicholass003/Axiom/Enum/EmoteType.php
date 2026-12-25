<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum EmoteType : int{
    use PacketIntEnumTrait;

    case STANDING = 0;
    case RIDING = 1;
    case LAYING = 2;
}