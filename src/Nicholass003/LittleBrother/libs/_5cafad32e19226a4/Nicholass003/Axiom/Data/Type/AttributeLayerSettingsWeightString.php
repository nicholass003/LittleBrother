<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\AttributeLayerSettingsWeightType;

class AttributeLayerSettingsWeightString extends AttributeLayerSettingsWeight{

    public function __construct(
        public readonly string $value
    ){
        parent::__construct(AttributeLayerSettingsWeightType::STRING);
    }
}