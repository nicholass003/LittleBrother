<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\LevelSoundType;

/**
 * @since v313
 * @deprecated v786
 */
class LevelSoundEventV2Packet implements Packet{

    public const ID = PacketIds::LEVEL_SOUND_EVENT_V2;
    public const RECIPIENT = PacketRecipient::BOTH;

    public LevelSoundType $sound;
    public Vec3 $position;
    public int $extraData = -1;
    public string $entityType = ":";
    public bool $isBabyMob = false;
    public bool $disableRelativeVolume = false;
}