<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class AttributeEnvironmentNoiseTransition extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $fromAttribute,
        public readonly AttributeValue $toAttribute,
        public readonly AttributeEnvironmentNoiseTransitionSettings $settings
    ){}
}