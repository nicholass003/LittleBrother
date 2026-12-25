<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Entity;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeModifier;

class UpdateAttribute{

    /**
     * @param AttributeModifier[] $modifiers
     */
    public function __construct(
        public readonly string $id,
        public readonly float $min,
        public readonly float $max,
        public readonly float $current,
        /** @since v729 */
        public readonly float $defaultMin,
        /** @since v729 */
        public readonly float $defaultMax,
        public readonly float $default,
        /** @since v544 */
        public readonly array $modifiers
    ){}
}