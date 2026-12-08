<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\Type\MatchmakingStateOptions;
use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Enum\MatchmakingState;

/** @since v2225 */
class ClientboundMatchmakingStatePacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_MATCHMAKING_STATE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public MatchmakingState $state;
    public string $destinationName;
    public ?MatchmakingStateOptions $options = null;
}