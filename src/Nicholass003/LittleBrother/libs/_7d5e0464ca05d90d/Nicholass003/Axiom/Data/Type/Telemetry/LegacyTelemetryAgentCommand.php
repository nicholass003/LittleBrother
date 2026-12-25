<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @deprecated v898 */
final class LegacyTelemetryAgentCommand extends LegacyTelemetryData{

    public function __construct(
        public readonly int $result,
        public readonly int $resultNumber,
        public readonly string $commandName,
        public readonly string $resultKey,
        public readonly string $resultString
    ){
        parent::__construct(LegacyTelemetryDataType::EMPTY);
    }
}