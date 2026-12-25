<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapDataFlags;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapDecoration;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapImage;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Map\MapTrackedObject;

class ClientboundMapItemDataPacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_MAP_ITEM_DATA;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $mapId;
    public MapDataFlags $type;
    public int $dimensionId;
    /** @since v354 */
    public bool $isLocked = false;
    /** @since v544 */
    public BlockPosition $origin;
    /** @var list<int> */
    public ?array $parentMapIds = null;
    public ?int $scale = null;
    /** @var list<MapTrackedObject> */
    public ?array $trackedEntities = null;
    /** @var list<MapDecoration> */
    public ?array $decorations = null;
    public ?int $xOffset = null;
    public ?int $yOffset = null;
    public ?MapImage $colors = null;
}