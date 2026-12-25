<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\SubChunk;

class SubChunkPacketEntryCommon{

    public function __construct(
        public readonly SubChunkPositionOffset $offset,
        public readonly int $requestResult,
        public readonly ?string $terrainData,
        public readonly ?SubChunkPacketHeightMapInfo $heightMap,
        /** @since v818 */
        public readonly ?SubChunkPacketHeightMapInfo $renderHeightMap,
        /** @since v2168 */
        public readonly ?int $heightMapType = null,
        /** @since v2168 */
        public readonly ?int $renderHeightMapType = null
    ){}
}