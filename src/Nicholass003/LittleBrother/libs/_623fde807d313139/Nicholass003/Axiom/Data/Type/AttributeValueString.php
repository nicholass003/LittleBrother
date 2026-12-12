<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\AttributeValueType;

/** @since v2259 */
class AttributeValueString extends AttributeValue{

    public function __construct(
        public readonly string $value,
        public readonly string $operation
    ){
        parent::__construct(AttributeValueType::STRING);
    }
}