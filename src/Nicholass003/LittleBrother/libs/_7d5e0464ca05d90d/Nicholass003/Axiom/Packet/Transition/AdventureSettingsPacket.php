<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class AdventureSettingsPacket implements Packet{

    public const ID = PacketIds::ADVENTURE_SETTINGS;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $flags;
    public int $userPermission;
    /** @deprecated v91 */
    public int $globalPermission = 0;
}