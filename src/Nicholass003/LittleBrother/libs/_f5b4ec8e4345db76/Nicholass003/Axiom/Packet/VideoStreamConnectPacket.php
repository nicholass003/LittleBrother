<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;

/**
 * @since v340
 * @deprecated v407
 */
class VideoStreamConnectPacket implements Packet{

    public const ID = PacketIds::VIDEO_STREAM_CONNECT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $serverUri;
    public float $frameSendFrequency;
    public int $action;
    /** @since v361 */
    public int $resolutionX = 0;
    /** @since v361 */
    public int $resolutionY = 0;
}