<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Camera;

class CameraFadeInstructionColor{

    public function __construct(
        public readonly float $red,
        public readonly float $green,
        public readonly float $blue
    ){}
}