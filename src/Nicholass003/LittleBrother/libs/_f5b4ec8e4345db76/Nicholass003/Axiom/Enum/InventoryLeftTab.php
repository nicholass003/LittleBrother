<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum InventoryLeftTab : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case CONSTRUCTION = 1;
    case EQUIPMENT = 2;
    case ITEMS = 3;
    case NATURE = 4;
    case SEARCH = 5;
    case SURVIVAL = 6;
}