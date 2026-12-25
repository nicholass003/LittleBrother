<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum InventoryRightTab : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case FULL_SCREEN = 1;
    case CRAFTING = 2;
    case ARMOR = 3;
}