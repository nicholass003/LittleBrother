<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\ArmorSlot;

class HurtArmorPacket implements Packet{

    public const ID = PacketIds::HURT_ARMOR;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $cause;
    public int $health;
    public ArmorSlot $armorSlotFlags;
    /** The wire value is a bit mask, which ArmorSlot cannot represent. */
    public ?int $rawArmorSlotFlags = null;
}