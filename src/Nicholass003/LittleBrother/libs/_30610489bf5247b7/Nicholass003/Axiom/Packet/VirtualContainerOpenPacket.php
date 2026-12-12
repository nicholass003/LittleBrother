<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type\ItemStackWrapper;

/** @since v2259 */
class VirtualContainerOpenPacket implements Packet{

    public const ID = PacketIds::VIRTUAL_CONTAINER_OPEN;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $containerId;
    public int $sessionId;
    public string $title;
    /** @var ItemStackWrapper[] at least one */
    public array $slots = [];
}