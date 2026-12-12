<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\MusicPlaybackState;

/** @since v2259 */
class MusicPlaybackFailureEntry{

    public function __construct(
        public readonly MusicPlaybackState $state,
        public readonly string $description
    ){}
}