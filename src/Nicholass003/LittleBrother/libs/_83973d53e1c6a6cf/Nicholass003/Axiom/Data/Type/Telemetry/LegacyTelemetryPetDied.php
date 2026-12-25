<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @deprecated v527 */
final class LegacyTelemetryPetDied extends LegacyTelemetryData{

    public function __construct(
        public readonly bool $killedByOwner,
        public readonly int $killerActorId,
        public readonly int $petActorId,
        public readonly int $damageSource,
        /** @since v340 */
        public readonly int $petType
    ){
        parent::__construct(LegacyTelemetryDataType::EMPTY);
    }
}