<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type;

class AttributeEnvironment{

    /** @since v2193 */
    public readonly ?NoiseAlignment $noiseAlignment;

    /**
     * Wire representation since v2225 (constant / transition / noise transition). The flat properties above are kept
     * populated for translation to/from older protocols.
     *
     * @since v2225
     */
    public readonly ?AttributeEnvironmentPayload $payload;

    public function __construct(
        public readonly string $name,
        public readonly ?AttributeValue $fromAttribute,
        public readonly AttributeValue $attribute,
        public readonly ?AttributeValue $toAttribute,
        public readonly int $currentTransitionTicks,
        public readonly int $totalTransitionTicks,
        public readonly string $easeType,
        /** @since v1001 */
        public readonly int $localTransitionTicks = 0,
        /** @since v1001 */
        public readonly bool $noiseTransition = false,
        ?NoiseAlignment $noiseAlignment = null,
        ?AttributeEnvironmentPayload $payload = null,
    ){
        $this->noiseAlignment = $noiseAlignment;
        $this->payload = $payload;
    }
}