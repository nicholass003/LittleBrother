<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Enum\BossEventType;

class BossEventPacket implements Packet{

    public const ID = PacketIds::BOSS_EVENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $bossActorUniqueId;
    public BossEventType $eventType;

    /** @deprecated v2193 */
    public int $playerActorUniqueId = -1;
    public float $healthPercent = 0.0;
    public string $title = "";
    public string $filteredTitle = "";
    /** @deprecated v1001 */
    public bool $darkenScreen = false;
    public int $color = 0;
    public int $overlay = 0;
}