<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;

/**
 * @since v291
 * @deprecated v594
 */
class ScriptCustomEventPacket implements Packet{

    public const ID = PacketIds::SCRIPT_CUSTOM_EVENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public string $eventName;
    public string $eventData;
}