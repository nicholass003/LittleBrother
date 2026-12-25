<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

abstract class GameRule{

    public function __construct(
        /** @since v440 */
        public readonly bool $isPlayerModifiable
    ){}
}