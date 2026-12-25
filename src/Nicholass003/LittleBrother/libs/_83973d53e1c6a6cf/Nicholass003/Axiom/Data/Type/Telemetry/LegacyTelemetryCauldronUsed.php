<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryCauldronUsed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $contentsColor,
        public readonly int $contentsType,
        public readonly int $fillLevel
    ){
        parent::__construct(LegacyTelemetryDataType::CAULDRON_USED);
    }
}