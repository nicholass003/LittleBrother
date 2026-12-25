<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;

/** @since v2225 */
final class AttributeEnvironmentTransitionSettings{

    public function __construct(
        public readonly int $totalTransitionTicks,
        public readonly int $currentTransitionTicks,
        public readonly CameraSetInstructionEaseType $easeType,
        public readonly string $clockName
    ){}
}