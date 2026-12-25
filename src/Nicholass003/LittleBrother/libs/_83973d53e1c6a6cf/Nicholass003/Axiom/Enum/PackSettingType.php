<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum PackSettingType : int{
    use PacketIntEnumTrait;

    case FLOAT = 0;
    case BOOL = 1;
    case STRING = 2;
    /** @since v2193 */
    case STRING_ARRAY = 3;
}