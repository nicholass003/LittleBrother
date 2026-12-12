<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2259 */
class PlayerToggleArmorVisibilityRequestPacket implements Packet{

    public const ID = PacketIds::PLAYER_TOGGLE_ARMOR_VISIBILITY_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public bool $hideArmor;
}