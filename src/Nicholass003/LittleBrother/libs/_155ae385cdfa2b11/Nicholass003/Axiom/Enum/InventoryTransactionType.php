<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum InventoryTransactionType : int{
    use PacketIntEnumTrait;

    case NORMAL = 0;
    case MISMATCH = 1;
    case USE_ITEM = 2;
    case USE_ITEM_ON_ENTITY = 3;
    case RELEASE_ITEM = 4;
}