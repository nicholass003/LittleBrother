<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Experiments;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackStackEntry;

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
    /** @since v388 */
    public string $baseGameVersion = "*";

    /** @since v419 */
    public Experiments $experiments;

    /**
     * @since v671
     * @deprecated v2259
     */
    public bool $useVanillaEditorPacks = false;
    /** @since v2259 */
    public int $editorPackTypes = 0;
    /**
     * @since v313
     * @deprecated v419
     */
    public bool $experimental = false;
}