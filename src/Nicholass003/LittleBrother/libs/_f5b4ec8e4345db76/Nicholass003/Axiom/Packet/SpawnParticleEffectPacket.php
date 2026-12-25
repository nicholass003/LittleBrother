<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\DimensionIds;

class SpawnParticleEffectPacket implements Packet{

    public const ID = PacketIds::SPAWN_PARTICLE_EFFECT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public DimensionIds $dimensionId = DimensionIds::OVERWORLD;
    public ?int $rawDimensionId = null;
    /** @since v332 */
    public int $actorUniqueId = -1;
    public Vec3 $position;
    public string $particleName;
    /** @since v503 */
    public ?string $molangVariablesJson = null;
}