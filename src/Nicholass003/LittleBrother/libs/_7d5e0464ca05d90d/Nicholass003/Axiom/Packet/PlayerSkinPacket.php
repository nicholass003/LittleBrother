<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Skin\SkinData;

class PlayerSkinPacket implements Packet{

    public const ID = PacketIds::PLAYER_SKIN;
    public const RECIPIENT = PacketRecipient::BOTH;

    public string $uuid;
    public SkinData $skin;
    public string $newSkinName = "";
    public string $oldSkinName = "";
    /** @since v390 */
    public bool $isVerified = true;
}