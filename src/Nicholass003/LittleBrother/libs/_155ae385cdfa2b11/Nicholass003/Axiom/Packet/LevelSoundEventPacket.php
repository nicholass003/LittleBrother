<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\EntityIds;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\LevelSoundType;

class LevelSoundEventPacket implements Packet{

    public const ID = PacketIds::LEVEL_SOUND_EVENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public LevelSoundType $sound;
    public ?string $rawSound = null;
    public Vec3 $position;
    public int $extraData = -1;
    public EntityIds $entityType = EntityIds::UNKNOWN;
    public ?string $rawEntityType = null;
    public bool $isBabyMob = false;
    public bool $disableRelativeVolume = false;
    /** @since v786 */
    public int $actorUniqueId = -1;
    /** @since v975 */
    public ?Vec3 $firePosition = null;
}