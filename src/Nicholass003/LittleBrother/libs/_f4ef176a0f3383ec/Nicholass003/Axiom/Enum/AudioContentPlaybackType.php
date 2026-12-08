<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : int{
    use OrdinalEnumTrait;

    case MUSIC = 0;
    case SOUND = 1;
}