<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ChunkPosition;

class LevelChunkPacket implements Packet{

    public const ID = PacketIds::LEVEL_CHUNK;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public ChunkPosition $position;
    /** @since v649 */
    public int $dimensionId = 0;
    public int $subChunkCount;
    public bool $clientSubChunkRequestsEnabled = false;

    // v2168: New field replaces clientSubChunkRequestsEnabled logic
    /** @since v2168 */
    public ?int $subChunkRequestLimit = null;

    public ?array $usedBlobHashes = null;
    // v2168: New field, cacheEnabled is now separate from usedBlobHashes
    /** @since v2168 */
    public bool $cacheEnabled = false;

    public string $payload;

    /** @since v2225 */
    public bool $clientBiomeUpdate = false;
}