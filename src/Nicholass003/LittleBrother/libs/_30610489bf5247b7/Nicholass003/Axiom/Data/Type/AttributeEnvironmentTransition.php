<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class AttributeEnvironmentTransition extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $fromAttribute,
        public readonly AttributeValue $toAttribute,
        public readonly AttributeEnvironmentTransitionSettings $settings
    ){}
}