<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Armor\ArmorSlotAndDamagePair;

class PlayerArmorDamagePacket implements Packet{

    public const ID = PacketIds::PLAYER_ARMOR_DAMAGE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<ArmorSlotAndDamagePair> */
    public array $armorSlotAndDamagePairs = [];
}