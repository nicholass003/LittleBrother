<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : string{
    use OrdinalEnumTrait;

    case MUSIC = "music";
    case SOUND = "sound";
    /** @since v2259 */
    case CONCURRENT_MUSIC = "concurrentmusic";
}