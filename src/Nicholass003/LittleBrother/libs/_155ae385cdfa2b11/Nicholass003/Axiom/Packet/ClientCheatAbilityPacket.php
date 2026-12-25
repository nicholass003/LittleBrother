<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AbilitiesData;

/**
 * @since v567
 * @deprecated v594
 */
class ClientCheatAbilityPacket implements Packet{

    public const ID = PacketIds::CLIENT_CHEAT_ABILITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public AbilitiesData $data;
}