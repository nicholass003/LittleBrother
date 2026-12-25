<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Skin;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\PersonaSkinPieceType;

class PersonaPieceTintColor{

    /** @param list<Color> $colors */
    public function __construct(
        public readonly PersonaSkinPieceType $pieceType,
        public readonly array $colors
    ){}
}