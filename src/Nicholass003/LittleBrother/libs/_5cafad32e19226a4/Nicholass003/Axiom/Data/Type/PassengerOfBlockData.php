<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Enum\EmoteType;

/** @since v2225 */
final class PassengerOfBlockData{

    public function __construct(
        public readonly BlockPosition $blockPosition,
        public readonly Vec3 $offset,
        public readonly float $rotation,
        public readonly float $rotationLimit,
        public readonly EmoteType $emoteType
    ){}
}