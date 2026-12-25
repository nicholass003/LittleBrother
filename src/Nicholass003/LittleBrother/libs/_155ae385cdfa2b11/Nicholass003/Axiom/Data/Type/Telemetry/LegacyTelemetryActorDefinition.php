<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryActorDefinition extends LegacyTelemetryData{

    public function __construct(
        public readonly string $eventName
    ){
        parent::__construct(LegacyTelemetryDataType::ACTOR_DEFINITION);
    }
}