<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;

class ResourcePacksReadyForValidationPacket implements Packet{

    public const ID = PacketIds::RESOURCE_PACKS_READY_FOR_VALIDATION;
    public const RECIPIENT = PacketRecipient::SERVER;
}