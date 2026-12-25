<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;

class ActorPickRequestPacket implements Packet{

    public const ID = PacketIds::ACTOR_PICK_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $actorUniqueId;
    public int $hotbarSlot;
    /** @since v465 */
    public bool $addUserData = false;
}