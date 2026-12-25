<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\EmoteFlags;

class EmotePacket implements Packet{

    public const ID = PacketIds::EMOTE;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;
    public string $emoteId;
    /** @since v729 */
    public int $emoteLengthTicks = 0;
    /** @since v589 */
    public string $xboxUserId = "";
    /** @since v589 */
    public string $platformChatId = "";
    public EmoteFlags $flags;
}