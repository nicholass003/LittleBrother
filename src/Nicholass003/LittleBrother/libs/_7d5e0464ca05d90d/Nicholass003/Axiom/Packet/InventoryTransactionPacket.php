<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\InventoryTransactionChangedSlotsHack;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\TransactionData;

class InventoryTransactionPacket implements Packet{

    public const ID = PacketIds::INVENTORY_TRANSACTION;
    public const RECIPIENT = PacketRecipient::BOTH;

    /** @since v407 */
    public int $requestId = 0;
    /**
     * @since v407
     * @var list<InventoryTransactionChangedSlotsHack>
     */
    public array $requestChangedSlots = [];
    /** @since v1001 */
    public bool $hasLegacySetSlots = false;
    /** @since v1001 */
    public bool $hasTransactionData = false;
    public TransactionData $trData;
}