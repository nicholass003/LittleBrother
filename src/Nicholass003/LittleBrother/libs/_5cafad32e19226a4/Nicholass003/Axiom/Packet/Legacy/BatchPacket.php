<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class BatchPacket implements Packet{

    public const ID = PacketIds::BATCH;
    public const RECIPIENT = PacketRecipient::BOTH;

    /**
     * Who receives the inner packets. Serverbound entries carry the 0x8e prefix, clientbound
     * entries start directly with the packet ID. Must be CLIENT or SERVER when encoding.
     */
    public PacketRecipient $recipient = PacketRecipient::CLIENT;

    /** @var Packet[] */
    public array $packets = [];
}