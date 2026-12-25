<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class AddPaintingPacket implements Packet{

    public const ID = PacketIds::ADD_PAINTING;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v91 */
    public int $actorUniqueId = 0;
    public int $actorRuntimeId;
    public BlockPosition $blockPosition;
    public int $direction;
    public string $title;
}