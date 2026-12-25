<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;

/** @deprecated v419 */
class ActorFallPacket implements Packet{

    public const ID = PacketIds::ACTOR_FALL;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;
    public float $fallDistance;
    public bool $isInVoid;
}