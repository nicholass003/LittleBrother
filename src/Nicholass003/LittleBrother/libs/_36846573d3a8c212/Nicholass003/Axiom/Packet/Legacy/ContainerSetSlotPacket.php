<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class ContainerSetSlotPacket implements Packet{

    public const ID = PacketIds::CONTAINER_SET_SLOT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $windowid;
    public int $slot;
    public int $hotbarSlot;
    public ItemStack $item;
}