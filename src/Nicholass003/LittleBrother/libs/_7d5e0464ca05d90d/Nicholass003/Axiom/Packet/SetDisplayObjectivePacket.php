<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v261 */
class SetDisplayObjectivePacket implements Packet{

    public const ID = PacketIds::SET_DISPLAY_OBJECTIVE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $displaySlot;
    public string $objectiveName;
    public string $displayName;
    public string $criteriaName;
    public int $sortOrder;
}