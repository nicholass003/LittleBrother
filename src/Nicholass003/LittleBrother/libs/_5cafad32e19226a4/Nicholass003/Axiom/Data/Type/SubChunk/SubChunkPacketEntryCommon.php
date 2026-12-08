<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\SubChunk;

class SubChunkPacketEntryCommon{

    public function __construct(
        public readonly SubChunkPositionOffset $offset,
        public readonly int $requestResult,
        public readonly ?string $terrainData,
            public readonly ?SubChunkPacketHeightMapInfo $heightMap,
            public readonly ?SubChunkPacketHeightMapInfo $renderHeightMap,
            /** @since v2168 type bytes, which are independent of the height map data */
            public readonly ?int $heightMapType = null,
            /** @since v2168 */
            public readonly ?int $renderHeightMapType = null
        ){}
}