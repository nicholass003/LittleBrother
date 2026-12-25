<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\AttributeValueType;

/** @since v2272 */
class AttributeValueAtmosphere extends AttributeValue{

    public const OPERATION_OVERRIDE = "override";
    public const OPERATION_ALPHA_BLEND = "alpha_blend";

    public function __construct(
        public readonly string $operation,
        public readonly ?AttributeValueColorValue $skyZenithColor = null,
        public readonly ?AttributeValueColorValue $skyHorizonColor = null,
        public readonly ?float $horizonBlendMin = null,
        public readonly ?float $horizonBlendStart = null,
        public readonly ?float $horizonBlendMieStart = null,
        public readonly ?float $horizonBlendMax = null,
        public readonly ?float $rayleighStrength = null,
        public readonly ?float $sunMieStrength = null,
        public readonly ?float $moonMieStrength = null,
        public readonly ?float $sunGlareShape = null
    ){
        parent::__construct(AttributeValueType::ATMOSPHERE);
    }
}