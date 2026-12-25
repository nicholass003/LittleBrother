<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class MoveEntityPacket implements Packet{

    public const ID = PacketIds::MOVE_ENTITY;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;
    public Vec3 $position;
    public float $pitch;
    public float $headYaw;
    public float $yaw;
    /** @since v113 */
    public bool $onGround = false;
    /** @since v113 */
    public bool $teleported = false;
}