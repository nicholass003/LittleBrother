<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class AdventureSettingsPacket implements Packet{

    public const ID = PacketIds::ADVENTURE_SETTINGS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $flags;
}