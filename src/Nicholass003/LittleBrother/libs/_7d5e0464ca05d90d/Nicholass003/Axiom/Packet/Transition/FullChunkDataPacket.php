<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class FullChunkDataPacket implements Packet{

    public const ID = PacketIds::FULL_CHUNK_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $chunkX;
    public int $chunkZ;
    public string $data;
    /** @deprecated v92 */
    public int $order = 0;
}