<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class ServerToClientHandshakePacket implements Packet{

    public const ID = PacketIds::SERVER_TO_CLIENT_HANDSHAKE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $publicKey;
    public string $serverToken;
}