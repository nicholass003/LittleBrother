<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class InventoryActionPacket implements Packet{

    public const ID = PacketIds::INVENTORY_ACTION;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actionId;
    public ItemStack $item;
    /** @since v113 */
    public int $enchantmentId = 0;
    /** @since v113 */
    public int $enchantmentLevel = 0;
}