<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum EmoteType : int{
    use OrdinalEnumTrait;

    case STANDING = 0;
    case RIDING = 1;
    case LAYING = 2;
}