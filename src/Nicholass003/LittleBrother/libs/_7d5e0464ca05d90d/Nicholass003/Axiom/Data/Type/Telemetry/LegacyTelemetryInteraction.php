<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryInteraction extends LegacyTelemetryData{

    public function __construct(
        /** @since v671 */
        public readonly int $interactedActorId,
        public readonly int $interactionType,
        public readonly int $actorType,
        public readonly int $actorVariant,
        public readonly int $actorColor
    ){
        parent::__construct(LegacyTelemetryDataType::INTERACTION);
    }
}