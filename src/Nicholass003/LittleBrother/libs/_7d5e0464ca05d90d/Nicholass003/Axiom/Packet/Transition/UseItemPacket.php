<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class UseItemPacket implements Packet{

    public const ID = PacketIds::USE_ITEM;
    public const RECIPIENT = PacketRecipient::SERVER;

    public BlockPosition $blockPosition;
    /** @since v92 */
    public int $blockId = 0;
    public int $face;
    public Vec3 $clickPosition;
    public Vec3 $playerPosition;
    public int $hotbarSlot;
    public ItemStack $item;
}