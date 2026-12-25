<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum MetadataPropertyType : int{
    use PacketIntEnumTrait;

    case BYTE = 0;
    case SHORT = 1;
    case INT = 2;
    case FLOAT = 3;
    case STRING = 4;
    case COMPOUND_TAG = 5;
    case BLOCK_POS = 6;
    case LONG = 7;
    case VEC3 = 8;
}