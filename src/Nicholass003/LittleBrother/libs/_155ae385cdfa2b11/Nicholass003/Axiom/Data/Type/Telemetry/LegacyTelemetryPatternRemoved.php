<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @deprecated v527 */
final class LegacyTelemetryPatternRemoved extends LegacyTelemetryData{

    public function __construct(
        public readonly int $itemId,
        public readonly int $auxValue,
        public readonly int $patternsSize,
        public readonly int $patternIndex,
        public readonly int $patternColor
    ){
        parent::__construct(LegacyTelemetryDataType::EMPTY);
    }
}