<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryBossKilled extends LegacyTelemetryData{

    public function __construct(
        public readonly int $bossActorId,
        public readonly int $partySize,
        public readonly int $bossType
    ){
        parent::__construct(LegacyTelemetryDataType::BOSS_KILLED);
    }
}