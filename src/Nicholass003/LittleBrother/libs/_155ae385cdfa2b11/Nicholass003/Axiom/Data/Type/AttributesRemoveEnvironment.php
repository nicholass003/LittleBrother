<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\AttributeLayerSyncType;

class AttributesRemoveEnvironment extends AttributeLayerSyncPayload{

    public function __construct(
        public readonly string $name,
        public readonly int $dimension,
        public readonly array $attributes
    ){
        parent::__construct(AttributeLayerSyncType::REMOVE_ENVIRONMENT);
    }
}