<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/**
 * @since v92
 * @deprecated v113
 */
class PlayerFallPacket implements Packet{

    public const ID = PacketIds::PLAYER_FALL;
    public const RECIPIENT = PacketRecipient::SERVER;

    public float $fallDistance;
}