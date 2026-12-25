<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\BlockPosition;

class AddVolumeEntityPacket implements Packet{

    public const ID = PacketIds::ADD_VOLUME_ENTITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $entityNetId;
    public string $nbtData; // binary NBT compound
    /** @since v486 */
    public string $jsonIdentifier = "";
    /** @since v486 */
    public string $instanceName = "";
    /** @since v503 */
    public BlockPosition $minBound;
    /** @since v503 */
    public BlockPosition $maxBound;
    /** @since v503 */
    public int $dimension = 0;
    /** @since v465 */
    public string $engineVersion = "";
}