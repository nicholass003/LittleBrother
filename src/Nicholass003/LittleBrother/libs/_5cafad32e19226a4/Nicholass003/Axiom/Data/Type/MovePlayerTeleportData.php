<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

final class MovePlayerTeleportData{

    public function __construct(
        public readonly int $cause,
        public readonly int $sourceActorType
    ){}
}