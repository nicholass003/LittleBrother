<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ShiftCollection;

/** @since v2272 */
class ClientboundShiftCollectionsPacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_SHIFT_COLLECTIONS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<ShiftCollection> */
    public array $collections = [];
}