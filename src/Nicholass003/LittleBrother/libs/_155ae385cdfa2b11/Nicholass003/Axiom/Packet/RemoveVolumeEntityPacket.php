<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

class RemoveVolumeEntityPacket implements Packet{

    public const ID = PacketIds::REMOVE_VOLUME_ENTITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $entityNetId;
    /** @since v503 */
    public int $dimension = 0;
}