<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class PlayStatusPacket implements Packet{

    public const ID = PacketIds::PLAY_STATUS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public const LOGIN_SUCCESS = 0;
    public const LOGIN_FAILED_CLIENT = 1;
    public const LOGIN_FAILED_SERVER = 2;
    public const PLAYER_SPAWN = 3;

    public int $status;
}