<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\EmoteType;

/** @since v2225 */
final class PassengerOfBlockData{

    public function __construct(
        public readonly BlockPosition $blockPosition,
        public readonly Vec3 $offset,
        public readonly float $rotation,
        public readonly float $rotationLimit,
        public readonly EmoteType $emoteType,
        /** @since v2259 */
        public readonly int $blockType = 0,
        /** @since v2259 raw 16 bytes, an empty string is the nil UUID */
        public readonly string $packUuid = ""
    ){}
}