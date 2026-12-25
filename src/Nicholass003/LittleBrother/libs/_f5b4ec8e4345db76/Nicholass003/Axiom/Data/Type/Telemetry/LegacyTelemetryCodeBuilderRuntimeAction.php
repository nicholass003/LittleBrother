<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryCodeBuilderRuntimeAction extends LegacyTelemetryData{

    public function __construct(
        public readonly string $action
    ){
        parent::__construct(LegacyTelemetryDataType::CODE_BUILDER_RUNTIME_ACTION);
    }
}