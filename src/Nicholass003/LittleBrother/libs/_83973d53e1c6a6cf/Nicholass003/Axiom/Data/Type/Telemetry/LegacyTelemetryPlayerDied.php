<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryPlayerDied extends LegacyTelemetryData{

    public function __construct(
        public readonly int $instigatorActorId,
        /** @since v389 */
        public readonly int $instigatorMobVariant,
        public readonly int $damageSource,
        /** @since v389 */
        public readonly bool $diedInRaid
    ){
        parent::__construct(LegacyTelemetryDataType::PLAYER_DIED);
    }
}