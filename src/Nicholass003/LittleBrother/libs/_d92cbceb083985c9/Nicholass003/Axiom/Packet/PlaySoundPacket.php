<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Sound\SoundAttachOptions;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Vec3;

class PlaySoundPacket implements Packet{

    public const ID = PacketIds::PLAY_SOUND;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $soundName;
    public Vec3 $position;
    public float $volume;
    public float $pitch;
    /** @since v975 */
    public ?int $serverSoundHandle = null;
    /** @since v2168 */
    public int $loopCount = 0;
    /** @since v2193 */
    public bool $bypassListenerRangeCheck = false;
    /** @since v2193 */
    public ?float $playbackPositionSeconds = null;
    /** @since v2259 */
    public ?float $startDelaySeconds = null;
    /** @since v2259 */
    public ?SoundAttachOptions $soundAttachOptions = null;
}