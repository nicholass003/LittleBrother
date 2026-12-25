<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v105 */
class PlaySoundPacket implements Packet{

    public const ID = PacketIds::PLAY_SOUND;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $soundName;
    public BlockPosition $blockPosition;
    public float $volume;
    public float $pitch;
}