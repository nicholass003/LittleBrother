<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v685 */
final class LegacyTelemetryItemUsed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $itemId,
        public readonly int $itemAux,
        public readonly int $useMethod,
        public readonly int $count
    ){
        parent::__construct(LegacyTelemetryDataType::ITEM_USED);
    }
}