<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackCdnUrl;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;

class ResourcePacksInfoPacket implements Packet{

    public const ID = PacketIds::RESOURCE_PACKS_INFO;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var ResourcePackInfoEntry[] */
    public array $resourcePackEntries = [];

    public bool $mustAccept;
    /** @since v662 */
    public bool $hasAddons = false;
    /** @since v332 */
    public bool $hasScripts = false;
    /** @since v818 */
    public bool $forceDisableVibrantVisuals = false;

    /** @since v766 */
    public string $worldTemplateId = "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00";
    /** @since v766 */
    public string $worldTemplateVersion = "";
    /**
     * @since v618
     * @deprecated v748
     * @var list<ResourcePackCdnUrl>
     */
    public array $cdnUrls = [];
    /**
     * @since v448
     * @deprecated v729
     */
    public bool $forceServerPacks = false;
    /**
     * @deprecated v729
     * @var list<BehaviorPackInfoEntry>
     */
    public array $behaviorPackEntries = [];
}