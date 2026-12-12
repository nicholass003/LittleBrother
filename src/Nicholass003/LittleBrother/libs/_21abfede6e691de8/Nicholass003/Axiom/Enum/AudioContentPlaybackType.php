<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : int{
    use OrdinalEnumTrait;

    case MUSIC = 0;
    case SOUND = 1;
    /** @since v2259 */
    case CONCURRENT_MUSIC = 2;
}