<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryPiglinBarter extends LegacyTelemetryData{

    public function __construct(
        public readonly int $itemId,
        public readonly bool $wasTargetingBarteringPlayer
    ){
        parent::__construct(LegacyTelemetryDataType::PIGLIN_BARTER);
    }
}