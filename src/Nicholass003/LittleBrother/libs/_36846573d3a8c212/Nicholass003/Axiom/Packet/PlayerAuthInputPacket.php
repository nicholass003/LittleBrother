<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\PlayerAuthInputData;

class PlayerAuthInputPacket implements Packet{

    public const ID = PacketIds::PLAYER_AUTH_INPUT;
    public const RECIPIENT = PacketRecipient::SERVER;

    public PlayerAuthInputData $input;
}