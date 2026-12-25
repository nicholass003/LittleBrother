<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryMobBorn extends LegacyTelemetryData{

    public function __construct(
        public readonly int $actorType,
        public readonly int $actorVariant,
        public readonly int $color
    ){
        parent::__construct(LegacyTelemetryDataType::MOB_BORN);
    }
}