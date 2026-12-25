<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class BatchPacket implements Packet{

    public const ID = PacketIds::BATCH;
    public const RECIPIENT = PacketRecipient::BOTH;

    public PacketRecipient $recipient = PacketRecipient::CLIENT;

    /** @var Packet[] */
    public array $packets = [];
}