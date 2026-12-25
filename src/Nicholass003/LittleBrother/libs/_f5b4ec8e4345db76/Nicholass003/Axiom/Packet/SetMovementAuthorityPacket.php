<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\ServerAuthMovementMode;

/**
 * @since v748
 * @deprecated v818
 */
class SetMovementAuthorityPacket implements Packet{

    public const ID = PacketIds::SET_MOVEMENT_AUTHORITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public ServerAuthMovementMode $mode;
}