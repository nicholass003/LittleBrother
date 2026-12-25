<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum StructureBlockType : int{
    use PacketIntEnumTrait;

    case DATA = 0;
    case SAVE = 1;
    case LOAD = 2;
    case CORNER = 3;
    case INVALID = 4;
    case EXPORT = 5;
}