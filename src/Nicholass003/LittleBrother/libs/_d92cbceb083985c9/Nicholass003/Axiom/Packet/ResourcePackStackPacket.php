<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\Experiments;
use Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;

class ResourcePackStackPacket implements Packet{

    public const ID = PacketIds::RESOURCE_PACK_STACK;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var ResourcePackStackEntry[] */
    public array $resourcePackStack = [];

    /** 
     * @deprecated v898
     * @var ResourcePackStackEntry[]
     */
    public array $behaviorPackStack = [];

    public bool $mustAccept;
    public string $baseGameVersion;

    public Experiments $experiments;

    /** @deprecated v2259 */
    public bool $useVanillaEditorPacks;
    /** @since v2259 */
    public int $editorPackTypes = 0;
}