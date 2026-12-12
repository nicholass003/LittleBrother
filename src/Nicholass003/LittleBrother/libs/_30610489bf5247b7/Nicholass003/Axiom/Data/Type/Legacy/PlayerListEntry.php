<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\Legacy;

/**
 * An added player of the player list.
 *
 * @since v41
 */
class PlayerListEntry{

    public function __construct(
        public readonly string $uuid,
        public readonly int $eid,
        public readonly string $username,
        public readonly string $skinName,
        public readonly string $skin
    ){}
}