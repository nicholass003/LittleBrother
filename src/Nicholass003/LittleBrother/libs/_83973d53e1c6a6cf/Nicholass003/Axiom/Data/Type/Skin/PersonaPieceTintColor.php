<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Skin;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PersonaSkinPieceType;

class PersonaPieceTintColor{

    /** @param list<Color> $colors */
    public function __construct(
        public readonly PersonaSkinPieceType $pieceType,
        public readonly array $colors
    ){}
}