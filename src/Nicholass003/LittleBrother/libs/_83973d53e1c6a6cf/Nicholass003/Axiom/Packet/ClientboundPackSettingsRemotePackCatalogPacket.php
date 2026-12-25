<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsPack;

/** @since v2272 */
class ClientboundPackSettingsRemotePackCatalogPacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_PACK_SETTINGS_REMOTE_PACK_CATALOG;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<RemotePackSettingsPack> */
    public array $packs = [];
}