<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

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