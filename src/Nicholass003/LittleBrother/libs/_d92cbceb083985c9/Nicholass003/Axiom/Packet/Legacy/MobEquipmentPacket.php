<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class MobEquipmentPacket implements Packet{

    public const ID = PacketIds::MOB_EQUIPMENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $eid;
    public ItemStack $item;
    public int $slot;
    public int $selectedSlot;
}