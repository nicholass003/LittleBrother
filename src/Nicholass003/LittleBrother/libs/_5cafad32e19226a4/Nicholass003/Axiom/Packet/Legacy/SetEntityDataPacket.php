<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_5cafad32e19226a4\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class SetEntityDataPacket implements Packet{

    public const ID = PacketIds::SET_ENTITY_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $eid;
    public EntityMetadata $metadata;
}