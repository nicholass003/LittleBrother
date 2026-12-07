<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class AttributeEnvironmentTransition extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $fromAttribute,
        public readonly AttributeValue $toAttribute,
        public readonly AttributeEnvironmentTransitionSettings $settings
    ){}
}