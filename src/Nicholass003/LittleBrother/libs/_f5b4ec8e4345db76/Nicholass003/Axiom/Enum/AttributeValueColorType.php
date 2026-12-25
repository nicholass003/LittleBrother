<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum AttributeValueColorType : int{
    use PacketIntEnumTrait;

    case HEX = 0;
    case RGB = 1;
}