<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Structure;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;

class StructureSettings{

    public function __construct(
        /** @since v361 */
        public string $paletteName,
        public bool $ignoreEntities,
        public bool $ignoreBlocks,
        /** @since v503 */
        public bool $allowNonTickingChunks,
        public BlockPosition $dimensions,
        public BlockPosition $offset,
        /** @since v361 */
        public int $lastTouchedByPlayerID,
        public int $rotation,
        public int $mirror,
        /** @since v440 */
        public int $animationMode,
        /** @since v440 */
        public float $animationSeconds,
        public float $integrityValue,
        public int $integritySeed,
        /** @since v388 */
        public Vec3 $pivot
    ){}
}