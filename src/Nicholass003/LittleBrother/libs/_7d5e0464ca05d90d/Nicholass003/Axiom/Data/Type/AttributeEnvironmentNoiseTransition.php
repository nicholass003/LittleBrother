<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class AttributeEnvironmentNoiseTransition extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $fromAttribute,
        public readonly AttributeValue $toAttribute,
        public readonly AttributeEnvironmentNoiseTransitionSettings $settings
    ){}
}