<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;

class BlockActorDataPacket implements Packet{

    public const ID = PacketIds::BLOCK_ACTOR_DATA;
    public const RECIPIENT = PacketRecipient::BOTH;

    public BlockPosition $blockPosition;
    public string $nbtData; // binary NBT compound
}