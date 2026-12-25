<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec2;

/** @deprecated v800 */
class PlayerInputPacket implements Packet{

    public const ID = PacketIds::PLAYER_INPUT;
    public const RECIPIENT = PacketRecipient::SERVER;

    public Vec2 $motion;
    public bool $jumping;
    public bool $sneaking;
}