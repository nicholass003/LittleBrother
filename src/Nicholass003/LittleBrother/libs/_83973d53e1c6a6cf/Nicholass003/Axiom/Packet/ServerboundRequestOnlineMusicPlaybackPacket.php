<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2259 */
class ServerboundRequestOnlineMusicPlaybackPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_REQUEST_ONLINE_MUSIC_PLAYBACK;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $requestId;
    public string $soundEventName;
}