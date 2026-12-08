<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_36846573d3a8c212\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2225 */
class ClientboundStonecutterSetRecipePacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_STONECUTTER_SET_RECIPE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $playerActorUniqueId;
    public int $containerId;
    public int $recipeIndex;
}