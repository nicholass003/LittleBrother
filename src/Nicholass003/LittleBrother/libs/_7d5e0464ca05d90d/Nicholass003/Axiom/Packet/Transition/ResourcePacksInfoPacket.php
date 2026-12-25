<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class ResourcePacksInfoPacket implements Packet{

    public const ID = PacketIds::RESOURCE_PACKS_INFO;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public bool $mustAccept;
    /** @var list<BehaviorPackInfoEntry> */
    public array $behaviorPackEntries = [];
    /** @var list<ResourcePackInfoEntry> */
    public array $resourcePackEntries = [];
}