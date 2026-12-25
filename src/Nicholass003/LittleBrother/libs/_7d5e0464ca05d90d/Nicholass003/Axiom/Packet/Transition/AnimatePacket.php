<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class AnimatePacket implements Packet{

    public const ID = PacketIds::ANIMATE;
    public const RECIPIENT = PacketRecipient::BOTH;

    /** @since v113 */
    public const FLAG_ROWING = 0x80;

    public int $action;
    public int $actorRuntimeId;
    /** @since v113 */
    public float $rowingTime = 0.0;
}