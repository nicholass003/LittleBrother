<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\ResourcePackClientResponseStatus;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Packet;

/** @since v91 */
class ResourcePackClientResponsePacket implements Packet{

    public const ID = PacketIds::RESOURCE_PACK_CLIENT_RESPONSE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public ResourcePackClientResponseStatus $status;
    /** @var list<string> */
    public array $packIds = [];
}