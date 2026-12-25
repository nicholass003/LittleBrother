<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;

class UpdateAttributesPacket implements Packet{

    public const ID = PacketIds::UPDATE_ATTRIBUTES;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actorRuntimeId;

    /** @var UpdateAttribute[] */
    public array $entries = [];

    /** @since v419 */
    public int $tick = 0;
}