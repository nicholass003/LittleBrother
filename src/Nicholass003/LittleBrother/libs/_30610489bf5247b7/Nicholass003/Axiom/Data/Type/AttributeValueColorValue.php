<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Enum\AttributeValueColorType;

abstract class AttributeValueColorValue{

    public function __construct(
        public readonly AttributeValueColorType $type
    ){}
}