<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\VirtualContainerCloseCause;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\VirtualContainerCloseRequestKind;

/** @since v2259 */
class VirtualContainerClosePacket implements Packet{

    public const ID = PacketIds::VIRTUAL_CONTAINER_CLOSE;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $sessionId;
    public VirtualContainerCloseRequestKind $kind;
    public VirtualContainerCloseCause $cause;
}