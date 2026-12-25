<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\PlayerPartyInfo;

class PartyChangedPacket implements Packet{

    public const ID = PacketIds::PARTY_CHANGED;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $partyId = '';
    /** @since v975 */
    public bool $partyLeader = false;

    /** @since v2225 */
    public ?PlayerPartyInfo $partyInfo = null;
}