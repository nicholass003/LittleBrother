<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class BatchPacket implements Packet{

    public const ID = PacketIds::BATCH;
    public const RECIPIENT = PacketRecipient::BOTH;

    public PacketRecipient $recipient = PacketRecipient::CLIENT;

    /** @var Packet[] */
    public array $packets = [];
}