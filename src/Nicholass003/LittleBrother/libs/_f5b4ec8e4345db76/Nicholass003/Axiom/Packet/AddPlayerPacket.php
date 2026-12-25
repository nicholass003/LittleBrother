<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemStackWrapper;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\PassengerOfBlockData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\PropertySyncData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Vec3;

class AddPlayerPacket implements Packet{

    public const ID = PacketIds::ADD_PLAYER;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $uuid; // 16 byte binary
    public string $username;
    public int $actorRuntimeId;
    /** @since v223 */
    public string $platformChatId = "";
    public Vec3 $position;
    public ?Vec3 $motion = null;
    public float $pitch = 0.0;
    public float $yaw = 0.0;
    public float $headYaw = 0.0;
    public ItemStackWrapper $item;
    /** @since v503 */
    public int $gameMode = 0;
    /** @var array<int, MetadataEntry> */
    public array $metadata = [];
    /** @since v557 */
    public PropertySyncData $syncedProperties;
    /** @since v534 */
    public UpdateAbilitiesPacket $abilitiesPacket;
    /** @var EntityLink[] */
    public array $links = [];
    /** @since v2225 */
    public ?PassengerOfBlockData $passengerBlockData = null;
    /** @since v282 */
    public string $deviceId = "";
    /** @since v388 */
    public int $buildPlatform = -1;
    /** @deprecated v534 */
    public ?int $actorUniqueId = null;
    /** @deprecated v534 */
    public ?AdventureSettingsPacket $adventureSettingsPacket = null;
    /**
     * @since v223
     * @deprecated v291
     */
    public string $thirdPartyName = "";
    /**
     * @since v223
     * @deprecated v291
     */
    public int $platformId = 0;
}