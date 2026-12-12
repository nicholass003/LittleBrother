<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Enum\AttributeValueType;

abstract class AttributeValue{

    public function __construct(
        public readonly AttributeValueType $type
    ){}
}