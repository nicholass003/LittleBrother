<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

class ContainerClosePacket implements Packet{

    public const ID = PacketIds::CONTAINER_CLOSE;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $windowId;
    /** @since v685 */
    public int $windowType = 0;
    /** @since v419 */
    public bool $server = false;
}