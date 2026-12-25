<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\VirtualContainerCloseCause;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\VirtualContainerCloseRequestKind;

/** @since v2259 */
class VirtualContainerClosePacket implements Packet{

    public const ID = PacketIds::VIRTUAL_CONTAINER_CLOSE;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $sessionId;
    public VirtualContainerCloseRequestKind $kind;
    public VirtualContainerCloseCause $cause;
}