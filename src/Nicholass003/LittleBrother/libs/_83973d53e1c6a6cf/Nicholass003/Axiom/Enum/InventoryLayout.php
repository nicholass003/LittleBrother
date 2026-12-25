<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum InventoryLayout : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case INVENTORY_ONLY = 1;
    case DEFAULT = 2;
    case RECIPE_BOOK_ONLY = 3;
}