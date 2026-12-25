<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryBossKilled extends LegacyTelemetryData{

    public function __construct(
        public readonly int $bossActorId,
        public readonly int $partySize,
        public readonly int $bossType
    ){
        parent::__construct(LegacyTelemetryDataType::BOSS_KILLED);
    }
}