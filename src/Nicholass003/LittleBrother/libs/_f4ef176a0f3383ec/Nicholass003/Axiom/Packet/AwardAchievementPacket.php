<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f4ef176a0f3383ec\Nicholass003\Axiom\Data\PacketRecipient;

class AwardAchievementPacket implements Packet{

    public const ID = PacketIds::AWARD_ACHIEVEMENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $achievementId;
}