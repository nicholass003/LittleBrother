<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class ContainerSetDataPacket implements Packet{

    public const ID = PacketIds::CONTAINER_SET_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $windowId;
    public int $property;
    public int $value;
}