<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;

/**
 * @since v361
 * @deprecated v419
 */
class UpdateBlockPropertiesPacket implements Packet{

    public const ID = PacketIds::UPDATE_BLOCK_PROPERTIES;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $nbt;
}