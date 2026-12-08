<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\Legacy\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class PlayerListPacket implements Packet{

    public const ID = PacketIds::PLAYER_LIST;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public const TYPE_ADD = 0;
    public const TYPE_REMOVE = 1;

    public int $type;
    /** @var PlayerListEntry[]|string[] entries when adding, UUIDs when removing */
    public array $entries = [];
}