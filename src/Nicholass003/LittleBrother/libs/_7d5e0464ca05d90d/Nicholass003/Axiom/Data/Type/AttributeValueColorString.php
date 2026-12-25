<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\AttributeValueColorType;

class AttributeValueColorString extends AttributeValueColorValue{

    public function __construct(
        public readonly string $value
    ){
        parent::__construct(AttributeValueColorType::HEX);
    }
}