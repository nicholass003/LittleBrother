<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class EntityEventPacket implements Packet{

    public const ID = PacketIds::ENTITY_EVENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public const HURT_ANIMATION = 2;
    public const DEATH_ANIMATION = 3;

    public int $eid;
    public int $event;
}