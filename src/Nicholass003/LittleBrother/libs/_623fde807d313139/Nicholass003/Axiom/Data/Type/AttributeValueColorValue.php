<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\AttributeValueColorType;

abstract class AttributeValueColorValue{

    public function __construct(
        public readonly AttributeValueColorType $type
    ){}
}