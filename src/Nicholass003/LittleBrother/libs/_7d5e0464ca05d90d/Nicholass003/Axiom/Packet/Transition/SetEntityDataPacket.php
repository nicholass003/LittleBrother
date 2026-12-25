<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class SetEntityDataPacket implements Packet{

    public const ID = PacketIds::SET_ENTITY_DATA;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;
    /** @var list<MetadataEntry> */
    public array $metadata = [];
}