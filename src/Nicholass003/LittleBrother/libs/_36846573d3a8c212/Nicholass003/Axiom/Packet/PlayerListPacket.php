<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\PlayerListType;

class PlayerListPacket implements Packet{

    public const ID = PacketIds::PLAYER_LIST;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public PlayerListType $type = PlayerListType::ADD;

    /** @var PlayerListEntry[] */
    public array $entries = [];
}