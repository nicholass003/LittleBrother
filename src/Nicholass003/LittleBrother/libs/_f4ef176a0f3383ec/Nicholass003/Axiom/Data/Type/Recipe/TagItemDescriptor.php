<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Recipe;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum\ItemDescriptorType;

final class TagItemDescriptor implements ItemDescriptor{

    public const ID = ItemDescriptorType::TAG;

    public function __construct(
        public readonly string $tag,
        /** @since v2168 only part of recipe ingredients */
        public readonly int $meta = 32767
        ){}
}