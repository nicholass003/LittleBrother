<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;

/** @deprecated v662 */
class ItemFrameDropItemPacket implements Packet{

    public const ID = PacketIds::ITEM_FRAME_DROP_ITEM;
    public const RECIPIENT = PacketRecipient::SERVER;

    public BlockPosition $blockPosition;
}