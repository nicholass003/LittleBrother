<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class PlayerListEntry{

    public function __construct(
        public readonly string $uuid,
        public readonly int $eid,
        public readonly string $username,
        public readonly string $skinName,
        public readonly string $skin
    ){}
}