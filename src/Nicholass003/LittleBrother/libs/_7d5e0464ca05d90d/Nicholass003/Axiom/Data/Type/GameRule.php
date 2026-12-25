<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

abstract class GameRule{

    public function __construct(
        /** @since v440 */
        public readonly bool $isPlayerModifiable
    ){}
}