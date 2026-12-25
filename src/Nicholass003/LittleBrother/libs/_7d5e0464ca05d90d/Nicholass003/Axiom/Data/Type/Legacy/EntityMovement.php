<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class EntityMovement{

    public function __construct(
        public readonly int $eid,
        public readonly float $x,
        public readonly float $y,
        public readonly float $z,
        public readonly float $yaw,
        public readonly float $headYaw,
        public readonly float $pitch
    ){}
}