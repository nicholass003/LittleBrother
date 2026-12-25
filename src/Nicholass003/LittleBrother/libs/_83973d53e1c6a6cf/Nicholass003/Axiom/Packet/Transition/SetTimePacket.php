<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class SetTimePacket implements Packet{

    public const ID = PacketIds::SET_TIME;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $time;
    /** @deprecated v113 */
    public bool $started = true;
}