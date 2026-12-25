<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

class ServerTelemetryData{

    public function __construct(
        public readonly string $serverId,
        public readonly string $scenarioId,
        public readonly string $worldId,
        public readonly string $ownerId,
    ){}
}