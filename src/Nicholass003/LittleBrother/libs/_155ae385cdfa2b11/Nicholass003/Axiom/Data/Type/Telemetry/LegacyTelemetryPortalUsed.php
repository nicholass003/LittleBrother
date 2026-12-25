<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryPortalUsed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $sourceDimensionId,
        public readonly int $targetDimensionId
    ){
        parent::__construct(LegacyTelemetryDataType::PORTAL_USED);
    }
}