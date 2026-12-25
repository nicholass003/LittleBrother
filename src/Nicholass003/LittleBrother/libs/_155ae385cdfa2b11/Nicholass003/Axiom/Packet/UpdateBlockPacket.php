<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;

class UpdateBlockPacket implements Packet{

    public const ID = PacketIds::UPDATE_BLOCK;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public BlockPosition $blockPosition;
    /** @since v223 */
    public int $blockRuntimeId;
    public int $flags;
    /** @since v261 */
    public int $dataLayerId = 0;
    /** @deprecated v223 */
    public ?int $legacyBlockId = null;
    /** @deprecated v223 */
    public ?int $legacyBlockData = null;
}