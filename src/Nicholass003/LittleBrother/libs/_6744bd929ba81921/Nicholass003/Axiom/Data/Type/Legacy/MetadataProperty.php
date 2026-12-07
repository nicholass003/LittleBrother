<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class MetadataProperty{

    public const TYPE_BYTE = 0;
    public const TYPE_SHORT = 1;
    public const TYPE_INT = 2;
    public const TYPE_FLOAT = 3;
    public const TYPE_STRING = 4;
    /** value is [id, count, damage] */
    public const TYPE_SLOT = 5;
    /** value is [x, y, z] */
    public const TYPE_POSITION = 6;

    public function __construct(
        public readonly int $index,
        public readonly int $type,
        public readonly int|float|string|array $value
    ){}
}