<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class ClientboundMapItemDataPacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_MAP_ITEM_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $mapId;
    public int $flags;
    /** @var list<int> */
    public array $parentMapIds = [];
    public int $scale = 0;
    /** @var list<MapDecoration> */
    public array $decorations = [];
    public int $xOffset = 0;
    public int $yOffset = 0;
    public ?MapImage $colors = null;
}