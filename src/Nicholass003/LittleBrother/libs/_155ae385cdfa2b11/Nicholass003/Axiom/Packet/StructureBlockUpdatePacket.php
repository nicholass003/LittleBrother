<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Structure\StructureEditorData;

class StructureBlockUpdatePacket implements Packet{

    public const ID = PacketIds::STRUCTURE_BLOCK_UPDATE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public BlockPosition $blockPosition;
    public StructureEditorData $structureEditorData;
    public bool $isPowered;
    /** @since v554 */
    public bool $waterlogged = false;
    /** @since v2259 */
    public bool $keepStructureVoid = false;
    /** @deprecated v361 */
    public bool $showAir = false;
    /** @deprecated v361 */
    public bool $ignoreStructureBlocks = true;
    /** @deprecated v361 */
    public ?BlockPosition $boundingBoxMin = null;
    /** @deprecated v361 */
    public ?BlockPosition $boundingBoxMax = null;
}