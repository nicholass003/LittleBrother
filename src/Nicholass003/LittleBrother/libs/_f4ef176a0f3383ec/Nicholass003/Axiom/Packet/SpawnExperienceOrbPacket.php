<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\Type\Vec3;

class SpawnExperienceOrbPacket implements Packet{

    public const ID = PacketIds::SPAWN_EXPERIENCE_ORB;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public Vec3 $position;
    public int $amount;
}