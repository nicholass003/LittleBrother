<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @deprecated v649 */
final class LegacyTelemetryMovementAnomaly extends LegacyTelemetryData{

    public function __construct(
        public readonly int $eventType,
        public readonly float $observedScore,
        public readonly float $averagePositionDelta,
        public readonly float $totalPositionDelta,
        public readonly float $minPositionDelta,
        public readonly float $maxPositionDelta
    ){
        parent::__construct(LegacyTelemetryDataType::EMPTY);
    }
}