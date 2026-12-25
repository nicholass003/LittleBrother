<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class SetSpawnPositionPacket implements Packet{

    public const ID = PacketIds::SET_SPAWN_POSITION;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v91 */
    public int $spawnType = 0;
    public BlockPosition $spawnPosition;
    /** @since v91 */
    public bool $spawnForced = false;
}