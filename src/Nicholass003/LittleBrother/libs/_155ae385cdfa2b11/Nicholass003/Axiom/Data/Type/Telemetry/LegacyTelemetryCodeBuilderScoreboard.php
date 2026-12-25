<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryCodeBuilderScoreboard extends LegacyTelemetryData{

    public function __construct(
        public readonly string $objectiveName,
        public readonly int $score
    ){
        parent::__construct(LegacyTelemetryDataType::CODE_BUILDER_SCOREBOARD);
    }
}