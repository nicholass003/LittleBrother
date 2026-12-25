<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

/** @deprecated v800 */
class CompressedBiomeDefinitionListPacket implements Packet{

    public const ID = PacketIds::COMPRESSED_BIOME_DEFINITION_LIST;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $payload;
}