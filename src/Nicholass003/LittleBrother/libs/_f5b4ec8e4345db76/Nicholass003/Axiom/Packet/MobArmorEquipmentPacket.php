<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;

class MobArmorEquipmentPacket implements Packet{

    public const ID = PacketIds::MOB_ARMOR_EQUIPMENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;

    public ItemStackWrapper $head;
    public ItemStackWrapper $chest;
    public ItemStackWrapper $legs;
    public ItemStackWrapper $feet;
    /** @since v712 */
    public ItemStackWrapper $body;
}