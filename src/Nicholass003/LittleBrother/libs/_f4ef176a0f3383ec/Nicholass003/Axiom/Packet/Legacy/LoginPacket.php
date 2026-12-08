<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class LoginPacket implements Packet{

    public const ID = PacketIds::LOGIN;
    public const RECIPIENT = PacketRecipient::SERVER;

    public string $username;
    public int $protocol1;
    public int $protocol2;
    //the fields below keep their defaults when protocol1 is older than 41, see LoginCodec
    public int $clientId = 0;
    public string $clientUUID = "";
    public string $serverAddress = "";
    public string $clientSecret = "";
    public string $skinName = "";
    public string $skin = "";
}