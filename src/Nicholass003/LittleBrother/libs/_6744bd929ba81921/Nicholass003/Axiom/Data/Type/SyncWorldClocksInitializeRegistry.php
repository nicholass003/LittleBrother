<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Enum\SyncWorldClocksType;

class SyncWorldClocksInitializeRegistry extends SyncWorldClocksPayload{

    public function __construct(
        public readonly array $clocks
    ){
        parent::__construct(SyncWorldClocksType::INITIALIZE_REGISTRY);
    }
}