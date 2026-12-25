<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Attribute;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class AddEntityPacket implements Packet{

    public const ID = PacketIds::ADD_ENTITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @since v91 */
    public int $actorUniqueId = 0;
    public int $actorRuntimeId;
    public int $type;
    public Vec3 $position;
    public Vec3 $motion;
    public float $pitch;
    public float $yaw;
    /** @var list<Attribute> */
    public array $attributes = [];
    /** @var list<MetadataEntry> */
    public array $metadata = [];
    /** @var list<EntityLink> */
    public array $links = [];
}