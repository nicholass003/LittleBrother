<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\SyncWorldClocksType;

class SyncWorldClocksAddTimeMarker extends SyncWorldClocksPayload{

    public function __construct(
        public readonly int $clockId,
        public readonly array $markers
    ){
        parent::__construct(SyncWorldClocksType::ADD_TIME_MARKER);
    }
}