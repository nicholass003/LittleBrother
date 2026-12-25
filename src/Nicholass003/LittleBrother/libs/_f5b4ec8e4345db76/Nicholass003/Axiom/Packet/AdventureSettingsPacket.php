<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;

/** @deprecated v554 */
class AdventureSettingsPacket implements Packet{

    public const ID = PacketIds::ADVENTURE_SETTINGS;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $flags = 0;
    public int $commandPermission = 0;
    public int $actionPermissions = 0;
    public int $playerPermission = 0;
    public int $customStoredPermissions = 0;
    public int $targetActorUniqueId = 0;
}