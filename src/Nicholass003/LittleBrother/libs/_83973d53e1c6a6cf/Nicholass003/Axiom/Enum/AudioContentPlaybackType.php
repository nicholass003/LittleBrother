<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : string{
    use OrdinalEnumTrait;

    case MUSIC = "music";
    case SOUND = "sound";
    /** @since v2259 */
    case CONCURRENT_MUSIC = "concurrentmusic";
}