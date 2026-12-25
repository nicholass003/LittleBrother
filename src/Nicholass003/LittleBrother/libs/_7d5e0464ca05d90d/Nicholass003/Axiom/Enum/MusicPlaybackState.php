<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum MusicPlaybackState : string{
    use OrdinalEnumTrait;

    case LOCAL = "local";
    case ONLINE = "online";
    case NOT_FOUND = "notfound";
    case PENDING = "pending";
}