<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_620a22daa35f84ce\Nicholass003\Axiom\Data\PacketRecipient;

class DeathInfoPacket implements Packet{

    public const ID = PacketIds::DEATH_INFO;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $causeAttackName;
    public array $messageList = [];
}