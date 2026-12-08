<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Legacy;

/**
 * An ID of zero or less is an empty slot on the wire.
 *
 * @since v41
 */
class ItemStack{

    public function __construct(
        public readonly int $id,
        public readonly int $count,
        public readonly int $damage,
        public readonly string $nbt
    ){}
}