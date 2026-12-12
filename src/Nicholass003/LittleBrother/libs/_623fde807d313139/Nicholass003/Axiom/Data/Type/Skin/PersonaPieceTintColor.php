<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Skin;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Enum\PersonaSkinPieceType;

class PersonaPieceTintColor{

    /**
     * @param list<Color> $colors length-prefixed on the wire, usually 4
     */
    public function __construct(
        public readonly PersonaSkinPieceType $pieceType,
        public readonly array $colors
    ){}
}