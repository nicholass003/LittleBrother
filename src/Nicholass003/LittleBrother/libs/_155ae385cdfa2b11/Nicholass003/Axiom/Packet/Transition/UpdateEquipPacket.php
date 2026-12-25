<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v113 */
class UpdateEquipPacket implements Packet{

    public const ID = PacketIds::UPDATE_EQUIP;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $windowId;
    public int $windowType;
    public int $windowSlotCount;
    public int $actorUniqueId;
    public string $nbt;
}