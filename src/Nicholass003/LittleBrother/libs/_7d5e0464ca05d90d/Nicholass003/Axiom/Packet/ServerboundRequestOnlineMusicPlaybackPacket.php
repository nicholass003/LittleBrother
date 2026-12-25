<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2259 */
class ServerboundRequestOnlineMusicPlaybackPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_REQUEST_ONLINE_MUSIC_PLAYBACK;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $requestId;
    public string $soundEventName;
}