<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class UpdateAttributesPacket implements Packet{

    public const ID = PacketIds::UPDATE_ATTRIBUTES;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actorRuntimeId;
    /** @var list<UpdateAttribute> */
    public array $entries = [];
}