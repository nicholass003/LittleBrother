<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum MusicPlaybackState : string{
    use OrdinalEnumTrait;

    case LOCAL = "local";
    case ONLINE = "online";
    case NOT_FOUND = "notfound";
    case PENDING = "pending";
}