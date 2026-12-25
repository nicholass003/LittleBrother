<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryWithCache;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryWithoutCache;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPosition;

class SubChunkPacket implements Packet{

    public const ID = PacketIds::SUB_CHUNK;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $dimension;
    public SubChunkPosition $baseSubChunkPosition;
    /** @var list<SubChunkPacketEntryWithCache|SubChunkPacketEntryWithoutCache> */
    public array $entries = [];
    /** @since v486 */
    public bool $cacheEnabled = false;
}