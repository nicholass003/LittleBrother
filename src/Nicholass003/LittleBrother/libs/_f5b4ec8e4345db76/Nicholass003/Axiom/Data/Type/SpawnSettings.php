<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

class SpawnSettings{

    public function __construct(
        /** @since v407 */
        public readonly int $biomeType,
        /** @since v407 */
        public readonly string $biomeName,
        public readonly int $dimension
    ){}
}