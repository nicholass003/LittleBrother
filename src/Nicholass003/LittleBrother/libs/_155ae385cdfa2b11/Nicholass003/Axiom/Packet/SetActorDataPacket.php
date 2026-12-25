<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\PropertySyncData;

class SetActorDataPacket implements Packet{

    public const ID = PacketIds::SET_ACTOR_DATA;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;

    /** @var MetadataEntry[] */
    public array $metadata = [];

    /** @since v557 */
    public PropertySyncData $syncedProperties;

    /** @since v419 */
    public int $tick = 0;
}