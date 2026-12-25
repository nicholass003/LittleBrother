<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\MusicPlaybackState;

/** @since v2259 */
class MusicPlaybackFailureEntry{

    public function __construct(
        public readonly MusicPlaybackState $state,
        public readonly string $description
    ){}
}