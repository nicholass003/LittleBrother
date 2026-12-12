<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum\AttributeValueType;

class AttributeValueFloat extends AttributeValue{

    public const OPERATION_OVERRIDE = "override";
    public const OPERATION_ALPHA_BLEND = "alpha_blend";
    public const OPERATION_ADD = "add";
    public const OPERATION_SUBTRACT = "subtract";
    public const OPERATION_MULTIPLY = "multiply";
    public const OPERATION_MINIMUM = "minimum";
    public const OPERATION_MAXIMUM = "maximum";

    public function __construct(
        public readonly float $value,
        public readonly string $operation,
        /** @since v2259 */
        public readonly ?float $constraintMin = null,
        /** @since v2259 */
        public readonly ?float $constraintMax = null
    ){
        parent::__construct(AttributeValueType::FLOAT);
    }
}