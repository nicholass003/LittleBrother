<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : string{
    use OrdinalEnumTrait;

    case MUSIC = "music";
    case SOUND = "sound";
    /** @since v2259 */
    case CONCURRENT_MUSIC = "concurrentmusic";
}