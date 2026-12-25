<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @deprecated v649 */
final class LegacyTelemetryMovementCorrected extends LegacyTelemetryData{

    public function __construct(
        public readonly float $positionDelta,
        public readonly float $observedScore,
        public readonly float $thresholdScore,
        public readonly float $thresholdDistance,
        public readonly int $thresholdDuration
    ){
        parent::__construct(LegacyTelemetryDataType::EMPTY);
    }
}