<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryPiglinBarter extends LegacyTelemetryData{

    public function __construct(
        public readonly int $itemId,
        public readonly bool $wasTargetingBarteringPlayer
    ){
        parent::__construct(LegacyTelemetryDataType::PIGLIN_BARTER);
    }
}