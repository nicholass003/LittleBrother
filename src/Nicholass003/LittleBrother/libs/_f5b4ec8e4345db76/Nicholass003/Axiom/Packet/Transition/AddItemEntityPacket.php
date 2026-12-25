<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class AddItemEntityPacket implements Packet{

    public const ID = PacketIds::ADD_ITEM_ENTITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v91 */
    public int $actorUniqueId = 0;
    public int $actorRuntimeId;
    public ItemStack $item;
    public Vec3 $position;
    public Vec3 $motion;
    /**
     * @var list<MetadataEntry>
     * @since v113
     */
    public array $metadata = [];
}