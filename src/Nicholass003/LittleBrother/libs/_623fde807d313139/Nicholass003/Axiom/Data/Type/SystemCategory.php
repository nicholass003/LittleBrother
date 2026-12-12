<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type;

final class SystemCategory{

    public function __construct(
        public readonly string $categoryName,
        public readonly int $systemIndex
    ){}
}