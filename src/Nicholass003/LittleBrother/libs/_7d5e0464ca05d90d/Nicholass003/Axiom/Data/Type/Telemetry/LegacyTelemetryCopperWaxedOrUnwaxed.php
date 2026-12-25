<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryCopperWaxedOrUnwaxed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $blockId
    ){
        parent::__construct(LegacyTelemetryDataType::COPPER_WAXED_OR_UNWAXED);
    }
}