<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryCopperWaxedOrUnwaxed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $blockId
    ){
        parent::__construct(LegacyTelemetryDataType::COPPER_WAXED_OR_UNWAXED);
    }
}