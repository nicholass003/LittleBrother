<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\FullContainerName;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemStackWrapper;

class InventoryContentPacket implements Packet{

    public const ID = PacketIds::INVENTORY_CONTENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $windowId;
    /** @var list<ItemStackWrapper> */
    public array $items = [];
    /** @since v729 */
    public FullContainerName $containerName;
    /** @since v748 */
    public ItemStackWrapper $storage;
    /**
     * @since v729
     * @deprecated v748
     */
    public int $dynamicContainerSize = 0;
    /**
     * @since v712
     * @deprecated v729
     */
    public int $dynamicContainerId = 0;
}