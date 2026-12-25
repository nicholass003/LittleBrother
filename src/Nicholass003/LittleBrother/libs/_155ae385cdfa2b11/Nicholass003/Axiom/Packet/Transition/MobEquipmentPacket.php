<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class MobEquipmentPacket implements Packet{

    public const ID = PacketIds::MOB_EQUIPMENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;
    public ItemStack $item;
    public int $inventorySlot;
    public int $hotbarSlot;
    /** @since v91 */
    public int $windowId = 0;
}