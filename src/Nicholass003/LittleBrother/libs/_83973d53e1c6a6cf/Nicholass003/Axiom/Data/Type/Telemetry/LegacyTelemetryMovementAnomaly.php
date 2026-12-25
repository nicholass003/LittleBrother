<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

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