<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec2;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;

class CameraSetInstruction{

    public function __construct(
        public readonly int $preset,
        public readonly ?CameraSetInstructionEase $ease,
        public readonly ?Vec3 $cameraPosition,
        public readonly ?CameraSetInstructionRotation $rotation,
        public readonly ?Vec3 $facingPosition,
        /** @since v712 */
        public readonly ?Vec2 $viewOffset,
        /** @since v748 */
        public readonly ?Vec3 $entityOffset,
        public readonly ?bool $default,
        /** @since v818 */
        public readonly bool $ignoreStartingValuesComponent
    ){}
}