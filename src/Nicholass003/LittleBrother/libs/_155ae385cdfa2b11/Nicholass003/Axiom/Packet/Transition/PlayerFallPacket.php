<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/**
 * @since v92
 * @deprecated v113
 */
class PlayerFallPacket implements Packet{

    public const ID = PacketIds::PLAYER_FALL;
    public const RECIPIENT = PacketRecipient::SERVER;

    public float $fallDistance;
}