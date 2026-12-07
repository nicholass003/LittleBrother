<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Enum\AttributeValueColorType;

class AttributeValueColorString extends AttributeValueColorValue{

    public function __construct(
        public readonly string $value
    ){
        parent::__construct(AttributeValueColorType::HEX);
    }
}