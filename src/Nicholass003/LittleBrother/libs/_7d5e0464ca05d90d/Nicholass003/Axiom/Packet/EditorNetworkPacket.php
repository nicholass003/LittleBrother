<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;

final class EditorNetworkPacket implements Packet{

    public const ID = PacketIds::EDITOR_NETWORK;
    public const RECIPIENT = PacketRecipient::BOTH;

    /** @since v712 */
    public bool $isRouteToManager = false;
    /** @deprecated v944 */
    public string $nbtData; // binary NBT compound
    /** @since v944 */
    public string $rawVariantName = "";
    /** @since v944 */
    public string $rawVariantData = "";
}