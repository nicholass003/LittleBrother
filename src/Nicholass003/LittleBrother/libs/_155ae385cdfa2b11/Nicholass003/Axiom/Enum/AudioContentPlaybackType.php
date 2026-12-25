<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : string{
    use OrdinalEnumTrait;

    case MUSIC = "music";
    case SOUND = "sound";
    /** @since v2259 */
    case CONCURRENT_MUSIC = "concurrentmusic";
}