<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Data\Type\Camera;

class CameraSplineDefinition{

    public function __construct(
        public readonly string $name,
        public readonly CameraSplineInstruction $instruction
    ){}
}