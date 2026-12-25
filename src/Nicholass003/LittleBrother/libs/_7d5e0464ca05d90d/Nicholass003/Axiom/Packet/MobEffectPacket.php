<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\MobEffectEvent;

class MobEffectPacket implements Packet{

    public const ID = PacketIds::MOB_EFFECT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actorRuntimeId;
    public MobEffectEvent $eventId;
    public int $effectId;
    public int $amplifier;
    public bool $particles = true;
    public int $duration;
    /** @since v662 */
    public int $tick = 0;
    /** @since v898 */
    public bool $ambient = true;
}