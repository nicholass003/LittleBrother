<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

/**
 * @since v388
 * @deprecated v685
 */
class TickSyncPacket implements Packet{

    public const ID = PacketIds::TICK_SYNC;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $clientSendTime;
    public int $serverReceiveTime;
}