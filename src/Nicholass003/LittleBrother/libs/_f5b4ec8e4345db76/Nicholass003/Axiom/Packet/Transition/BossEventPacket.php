<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\BossEventType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class BossEventPacket implements Packet{

    public const ID = PacketIds::BOSS_EVENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $bossActorUniqueId;
    public BossEventType $eventType;
    public int $playerActorUniqueId = 0;
    public string $title = '';
    public float $healthPercent = 0.0;
    public int $darkenScreen = 0;
    public int $color = 0;
    public int $overlay = 0;
}