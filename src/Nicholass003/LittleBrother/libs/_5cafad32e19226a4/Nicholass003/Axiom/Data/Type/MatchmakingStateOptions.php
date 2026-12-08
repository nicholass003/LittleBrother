<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class MatchmakingStateOptions{

    public function __construct(
        public readonly ?string $triggeringPlayerName = null,
        public readonly ?bool $triggeredByLocalPlayer = null
    ){}
}