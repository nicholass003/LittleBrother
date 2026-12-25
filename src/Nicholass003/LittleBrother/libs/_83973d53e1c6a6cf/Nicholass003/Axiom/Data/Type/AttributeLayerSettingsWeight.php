<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\AttributeLayerSettingsWeightType;

abstract class AttributeLayerSettingsWeight{

    public function __construct(
        public readonly AttributeLayerSettingsWeightType $type
    ){}
}