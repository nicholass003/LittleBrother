<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type;

class AttributeLayer{

    public function __construct(
        public readonly string $name,
        public readonly int $dimension,
        public readonly AttributeLayerSettings $settings,
        public readonly array $attributes,
        /** @since v1001 until v2225 */
        public readonly ?string $noiseName = null
        ){}
}