<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\BlockPaletteEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ItemTableEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\LegacyBlockPaletteEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\NetworkPermissionsData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\PlayerMovementSettingsData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ServerJoinInformation;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ServerTelemetryData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Vec3;

class StartGamePacket implements Packet{

    public const ID = PacketIds::START_GAME;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actorUniqueId;
    public int $actorRuntimeId;
    public int $gamemode;
    public Vec3 $position;
    public float $pitch;
    public float $yaw;
    public LevelSettingsData $levelSettings;
    public string $levelId;
    public string $worldName;
    public string $premiumWorldTemplateId;
    public bool $isTrial;
    public PlayerMovementSettingsData $movement;
    public int $currentTick;
    public int $enchantmentSeed;
    /**
     * @since v419
     * @var BlockPaletteEntry[]
     */
    public array $blockPalette;
    /** @since v282 */
    public string $multiplayerCorrelationId = "";
    /** @since v407 */
    public bool $enableNewInventorySystem = false;
    /** @since v440 */
    public string $serverSoftwareVersion = "";
    /** @since v527 */
    public string $playerActorProperties = "\x0a\x00\x00"; // raw NBT
    /** @since v475 */
    public int $blockPaletteChecksum = 0;
    /** @since v527 */
    public string $worldTemplateId = "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00";
    /** @since v544 */
    public bool $enableClientSideChunkGeneration = false;
    /** @since v582 */
    public bool $blockNetworkIdsAreHashes = false;
    /**
     * @since v827
     * @deprecated v898
     */
    public bool $enableTickDeathSystems = false;
    /** @since v1001 */
    public bool $isLoggingChat = false;
    /** @since v589 */
    public NetworkPermissionsData $networkPermissions;

    /** @since v924 */
    public ?ServerJoinInformation $serverJoinInformation = null;
    /** @since v924 */
    public ?ServerTelemetryData $serverTelemetryData = null;
    /**
     * @since v361
     * @deprecated v776
     * @var list<ItemTableEntry>
     */
    public array $itemTable = [];
    /**
     * @since v388
     * @deprecated v419
     */
    public string $blockPaletteNbt = "\x09\x00\x00\x00";
    /**
     * @since v282
     * @deprecated v388
     * @var list<LegacyBlockPaletteEntry>
     */
    public array $legacyBlockPalette = [];
}