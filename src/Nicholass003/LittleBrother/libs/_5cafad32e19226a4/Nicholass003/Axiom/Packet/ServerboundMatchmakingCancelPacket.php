<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2225 */
class ServerboundMatchmakingCancelPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_MATCHMAKING_CANCEL;
    public const RECIPIENT = PacketRecipient::SERVER;

}