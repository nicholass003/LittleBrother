<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\AttributeValueColorType;

class AttributeValueColorArray extends AttributeValueColorValue{

    public function __construct(
        public readonly Color $value
    ){
        parent::__construct(AttributeValueColorType::RGB);
    }
}