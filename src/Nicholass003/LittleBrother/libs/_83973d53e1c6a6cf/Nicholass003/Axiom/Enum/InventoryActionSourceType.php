<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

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