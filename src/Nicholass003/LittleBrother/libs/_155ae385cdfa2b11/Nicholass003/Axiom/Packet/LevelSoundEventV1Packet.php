<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LevelSoundType;

/** @deprecated v786 */
class LevelSoundEventV1Packet implements Packet{

    public const ID = PacketIds::LEVEL_SOUND_EVENT_V1;
    public const RECIPIENT = PacketRecipient::BOTH;

    public LevelSoundType $sound;
    public Vec3 $position;
    public int $extraData = -1;
    public int $entityType = 1;
    public bool $isBabyMob = false;
    public bool $disableRelativeVolume = false;
}