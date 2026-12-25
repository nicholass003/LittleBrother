<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

class AttributeLayerSettings{

    public function __construct(
        public readonly int $priority,
        public readonly AttributeLayerSettingsWeight $weight,
        public readonly bool $enabled,
        public readonly bool $transitionsPaused
    ){}
}