<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\AudioContentPlaybackType;

/** @since v2225 */
class ClientboundPlayAudioContentPacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_PLAY_AUDIO_CONTENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $sharedMetadata;
    public string $playbackContent;
    public AudioContentPlaybackType $playbackType;
    public PlaySoundPacket $playSound;
    /** @since v2272 */
    public float $fadeOutSeconds = 0.0;
}