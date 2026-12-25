<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class ContainerSetDataPacket implements Packet{

    public const ID = PacketIds::CONTAINER_SET_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $windowid;
    public int $property;
    public int $value;
}