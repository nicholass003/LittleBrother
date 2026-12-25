<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\AttributeValueColorType;

abstract class AttributeValueColorValue{

    public function __construct(
        public readonly AttributeValueColorType $type
    ){}
}