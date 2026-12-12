<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\PlayerPartyInfo;

class PartyChangedPacket implements Packet{

    public const ID = PacketIds::PARTY_CHANGED;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $partyId = '';
    /** @since v975 */
    public bool $partyLeader = false;

    /**
     * Since v2225 the packet carries only this optional value; $partyId / $partyLeader are kept in sync by the v2225
     * codec (and are used to build it on encode when this is null and $partyId is not empty).
     *
     * @since v2225
     */
    public ?PlayerPartyInfo $partyInfo = null;
}