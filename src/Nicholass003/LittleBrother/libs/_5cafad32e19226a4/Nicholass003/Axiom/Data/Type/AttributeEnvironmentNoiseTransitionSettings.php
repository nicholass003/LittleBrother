<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;

/** @since v2225 */
final class AttributeEnvironmentNoiseTransitionSettings{

    public function __construct(
        public readonly int $totalTransitionTicks,
        public readonly int $currentTransitionTicks,
        public readonly CameraSetInstructionEaseType $easeType,
        public readonly string $clockName,
        public readonly int $localTransitionTicks,
        public readonly string $noiseName,
        public readonly NoiseAlignment $noiseAlignment
    ){}
}