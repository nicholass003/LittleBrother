<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;

/** @deprecated v800 */
class PassengerJumpPacket implements Packet{

    public const ID = PacketIds::PASSENGER_JUMP;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $jumpStrength;
}