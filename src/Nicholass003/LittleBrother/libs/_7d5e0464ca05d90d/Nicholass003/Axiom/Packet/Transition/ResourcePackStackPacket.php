<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class ResourcePackStackPacket implements Packet{

    public const ID = PacketIds::RESOURCE_PACK_STACK;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public bool $mustAccept;
    /** @var list<ResourcePackStackEntry> */
    public array $behaviorPackStack = [];
    /** @var list<ResourcePackStackEntry> */
    public array $resourcePackStack = [];
}