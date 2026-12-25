<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\MusicPlaybackState;

/** @since v2259 */
class MusicPlaybackFailureEntry{

    public function __construct(
        public readonly MusicPlaybackState $state,
        public readonly string $description
    ){}
}