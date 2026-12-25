<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

final class SystemCategory{

    public function __construct(
        public readonly string $categoryName,
        public readonly int $systemIndex
    ){}
}