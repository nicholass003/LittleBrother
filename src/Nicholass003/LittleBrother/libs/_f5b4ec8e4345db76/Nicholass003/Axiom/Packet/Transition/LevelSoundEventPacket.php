<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class LevelSoundEventPacket implements Packet{

    public const ID = PacketIds::LEVEL_SOUND_EVENT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $sound;
    public Vec3 $position;
    public int $extraData;
    public int $pitch;
    public bool $isBabyMob;
    public bool $disableRelativeVolume;
}