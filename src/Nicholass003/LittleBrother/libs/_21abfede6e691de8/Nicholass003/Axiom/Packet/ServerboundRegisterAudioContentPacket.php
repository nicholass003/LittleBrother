<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Sound\AudioContentRegistrationEntry;

/** @since v2225 */
class ServerboundRegisterAudioContentPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_REGISTER_AUDIO_CONTENT;
    public const RECIPIENT = PacketRecipient::SERVER;

    /** @var list<AudioContentRegistrationEntry> */
    public array $registrations = [];
}