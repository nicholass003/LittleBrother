<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class ContainerSetContentPacket implements Packet{

    public const ID = PacketIds::CONTAINER_SET_CONTENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $windowId;
    /** @since v113 */
    public int $actorUniqueId = 0;
    /** @var list<ItemStack> */
    public array $slots = [];
    /** @var list<int> */
    public array $hotbar = [];
}