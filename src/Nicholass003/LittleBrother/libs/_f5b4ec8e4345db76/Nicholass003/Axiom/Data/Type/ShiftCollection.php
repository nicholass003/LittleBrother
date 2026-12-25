<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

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