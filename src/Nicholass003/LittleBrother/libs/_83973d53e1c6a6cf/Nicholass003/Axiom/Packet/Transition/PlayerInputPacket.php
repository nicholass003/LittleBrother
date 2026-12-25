<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class PlayerInputPacket implements Packet{

    public const ID = PacketIds::PLAYER_INPUT;
    public const RECIPIENT = PacketRecipient::SERVER;

    public float $motionX;
    public float $motionY;
    public bool $jumping;
    public bool $sneaking;
}