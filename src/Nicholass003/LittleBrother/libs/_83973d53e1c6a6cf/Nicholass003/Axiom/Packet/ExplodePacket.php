<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Vec3;

/** @deprecated v388 */
class ExplodePacket implements Packet{

    public const ID = PacketIds::EXPLODE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public Vec3 $position;
    public float $radius;
    /** @var list<BlockPosition> */
    public array $records = [];
}