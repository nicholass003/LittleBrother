<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_6744bd929ba81921\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class UseItemPacket implements Packet{

    public const ID = PacketIds::USE_ITEM;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $x;
    public int $y;
    public int $z;
    public int $face;
    public float $fx;
    public float $fy;
    public float $fz;
    public float $posX;
    public float $posY;
    public float $posZ;
    public ItemStack $item;
}