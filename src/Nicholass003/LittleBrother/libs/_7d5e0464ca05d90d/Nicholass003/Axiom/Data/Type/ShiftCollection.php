<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

/** @since v2272 */
final class ShiftCollection{

    /**
     * @param list<string> $steps
     */
    public function __construct(
        public readonly string $collectionName,
        public readonly array $steps
    ){}
}