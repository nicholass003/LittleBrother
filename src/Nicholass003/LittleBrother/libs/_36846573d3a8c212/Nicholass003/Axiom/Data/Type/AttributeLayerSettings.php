<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type;

class AttributeLayerSettings{

    public function __construct(
        public readonly int $priority,
        public readonly AttributeLayerSettingsWeight $weight,
        public readonly bool $enabled,
        public readonly bool $transitionsPaused
    ){}
}