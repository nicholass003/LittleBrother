<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class EventPacket implements Packet{

    public const ID = PacketIds::EVENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $playerRuntimeId;
    public int $eventData;
    public int $type;
}