<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum\AttributeLayerSettingsWeightType;

class AttributeLayerSettingsWeightString extends AttributeLayerSettingsWeight{

    public function __construct(
        public readonly string $value
    ){
        parent::__construct(AttributeLayerSettingsWeightType::STRING);
    }
}