<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class SetTimePacket implements Packet{

    public const ID = PacketIds::SET_TIME;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $time;
    /** @deprecated v113 */
    public bool $started = true;
}