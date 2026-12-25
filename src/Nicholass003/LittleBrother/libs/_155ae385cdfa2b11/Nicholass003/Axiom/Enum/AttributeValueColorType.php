<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum AttributeValueColorType : int{
    use PacketIntEnumTrait;

    case HEX = 0;
    case RGB = 1;
}