<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class PlayerPartyInfo{

    public function __construct(
        public readonly string $partyId,
        public readonly bool $partyLeader
    ){}
}