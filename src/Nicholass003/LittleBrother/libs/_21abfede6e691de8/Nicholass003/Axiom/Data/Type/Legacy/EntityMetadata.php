<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class EntityMetadata{

    /** @param MetadataProperty[] $properties in wire order */
    public function __construct(
        public readonly array $properties
    ){}
}