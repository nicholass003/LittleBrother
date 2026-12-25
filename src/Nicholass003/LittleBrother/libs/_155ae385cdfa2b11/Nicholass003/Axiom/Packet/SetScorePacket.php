<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Score\ScorePacketEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\SetScorePacketType;

/** @since v261 */
class SetScorePacket implements Packet{

    public const ID = PacketIds::SET_SCORE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public SetScorePacketType $type;
    /** @var list<ScorePacketEntry> */
    public array $entries = [];
}