<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum InventoryActionSourceType : int{
    use PacketIntEnumTrait;

    case CONTAINER = 0;
    case GLOBAL = 1;
    case WORLD = 2;
    case CREATIVE = 3;
    /**
     * @since v313
     * @deprecated v388
     */
    case CRAFTING_GRID = 100;
    case TODO = 99999;
}