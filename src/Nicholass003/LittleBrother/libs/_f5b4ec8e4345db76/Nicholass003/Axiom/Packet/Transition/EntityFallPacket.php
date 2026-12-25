<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v113 */
class EntityFallPacket implements Packet{

    public const ID = PacketIds::ENTITY_FALL;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $actorRuntimeId;
    public float $fallDistance;
    public bool $isInVoid;
}