<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum MusicPlaybackState : string{
    use OrdinalEnumTrait;

    case LOCAL = "local";
    case ONLINE = "online";
    case NOT_FOUND = "notfound";
    case PENDING = "pending";
}