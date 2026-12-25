<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

/**
 * @since v422
 * @deprecated v671
 */
class FilterTextPacket implements Packet{

    public const ID = PacketIds::FILTER_TEXT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public string $text;
    public bool $fromServer;
}