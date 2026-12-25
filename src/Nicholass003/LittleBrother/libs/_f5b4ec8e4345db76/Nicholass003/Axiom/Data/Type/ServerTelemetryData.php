<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

class ServerTelemetryData{

    public function __construct(
        public readonly string $serverId,
        public readonly string $scenarioId,
        public readonly string $worldId,
        public readonly string $ownerId,
    ){}
}