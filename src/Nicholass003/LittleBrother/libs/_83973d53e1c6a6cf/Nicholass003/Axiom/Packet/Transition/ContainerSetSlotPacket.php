<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class ContainerSetSlotPacket implements Packet{

    public const ID = PacketIds::CONTAINER_SET_SLOT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $windowId;
    public int $slot;
    public int $hotbarSlot;
    public ItemStack $item;
    /** @since v100 */
    public int $selectedSlot = 0;
}