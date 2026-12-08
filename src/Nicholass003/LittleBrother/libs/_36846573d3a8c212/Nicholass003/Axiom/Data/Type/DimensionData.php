<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type;

final class DimensionData{

    /** Placeholder used when the value comes from an older protocol that does not carry it. */
    public const DEFAULT_CLOUD_HEIGHT = 128;

    /** @since v2193 */
    public readonly int $dimensionType;
    /** @since v2193 */
    public readonly string $packId;
    /** @since v2193 */
    public readonly string $defaultBiome;
    /** @since v2225 */
    public readonly int $cloudHeight;
    /** @since v2225 */
    public readonly bool $renderClouds;

    public function __construct(
        public readonly int $maxHeight,
        public readonly int $minHeight,
        public readonly int $generator,
        int $dimensionType = 0,
        string $packId = '',
        string $defaultBiome = '',
        /** @since v2225 */
        int $cloudHeight = self::DEFAULT_CLOUD_HEIGHT,
        /** @since v2225 */
        bool $renderClouds = true
    ){
        $this->cloudHeight = $cloudHeight;
        $this->renderClouds = $renderClouds;
        $this->dimensionType = $dimensionType;
        $this->packId = $packId;
        $this->defaultBiome = $defaultBiome;
    }
}