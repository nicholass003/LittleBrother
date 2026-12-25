<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryMobKilled extends LegacyTelemetryData{

    public function __construct(
        public readonly int $instigatorActorId,
        public readonly int $targetActorId,
        /** @since v388 */
        public readonly int $instigatorChildActorType,
        public readonly int $damageSource,
        public readonly int $tradeTier,
        public readonly string $traderName
    ){
        parent::__construct(LegacyTelemetryDataType::MOB_KILLED);
    }
}