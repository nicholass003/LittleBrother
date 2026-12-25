<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Transition;

/** @since v81 */
class PlayerListEntry{

    public function __construct(
        public readonly string $uuid,
        public readonly int $actorUniqueId = 0,
        public readonly string $username = '',
        public readonly string $skinId = '',
        public readonly string $skinData = ''
    ){}
}