<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\WindowTypes;

class UpdateTradePacket implements Packet{

    public const ID = PacketIds::UPDATE_TRADE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $windowId;
    public WindowTypes $windowType = WindowTypes::TRADING;
    public int $windowSlotCount = 0;
    /** @since v313 */
    public int $tradeTier = 0;
    public int $traderActorUniqueId;
    public int $playerActorUniqueId;
    public string $displayName;
    /** @since v354 */
    public bool $isV2Trading = false;
    /** @since v354 */
    public bool $isEconomyTrading = false;
    public string $offers; // Raw NBT binary
    /** @deprecated v354 */
    public int $merchantTimer = 0;
    /** @deprecated v354 */
    public bool $isRecipeAddedOnUpdate = false;
}