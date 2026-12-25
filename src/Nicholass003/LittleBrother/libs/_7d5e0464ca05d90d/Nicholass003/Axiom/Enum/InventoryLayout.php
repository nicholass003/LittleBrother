<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum InventoryLayout : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case INVENTORY_ONLY = 1;
    case DEFAULT = 2;
    case RECIPE_BOOK_ONLY = 3;
}