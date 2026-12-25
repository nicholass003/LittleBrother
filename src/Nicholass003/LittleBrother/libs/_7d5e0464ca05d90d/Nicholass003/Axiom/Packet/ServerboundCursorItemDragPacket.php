<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\CursorItemDragState;

/** @since v2225 */
class ServerboundCursorItemDragPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_CURSOR_ITEM_DRAG;
    public const RECIPIENT = PacketRecipient::SERVER;

    public CursorItemDragState $state;
}