<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Education\EducationUriResource;

class LevelSettingsData{

    /**
     * @since v685
     * @deprecated v924
     */
    public readonly string $serverIdentifier;
    /**
     * @since v685
     * @deprecated v924
     */
    public readonly string $worldIdentifier;
    /**
     * @since v685
     * @deprecated v924
     */
    public readonly string $scenarioIdentifier;
    /**
     * @since v818
     * @deprecated v924
     */
    public readonly string $ownerIdentifier;
    /** @since v1001 */
    public readonly int $serverEditorConnectionPolicy;
    /** @since v1001 */
    public readonly bool $allowAnonymousBlockDropsInEditorWorlds;
    /** @since v2225 */
    public readonly int $editorLevelMigrationVersion;

    /**
     * @param array<string, mixed> $gameRules
     */
    public function __construct(
        public readonly int $seed,
        public readonly SpawnSettings $spawnSettings,
        public readonly int $generator,
        public readonly int $worldGamemode,
        /** @since v671 */
        public readonly bool $hardcore,
        public readonly int $difficulty,
        public readonly BlockPosition $spawnPosition,
        public readonly bool $hasAchievementsDisabled,
        /** @since v534 */
        public readonly int $editorWorldType,
        /** @since v582 */
        public readonly bool $createdInEditorMode,
        /** @since v582 */
        public readonly bool $exportedFromEditorMode,
        public readonly int $time,
        public readonly int $eduEditionOffer,
        /** @since v261 */
        public readonly bool $hasEduFeaturesEnabled,
        /** @since v407 */
        public readonly string $eduProductUUID,
        public readonly float $rainLevel,
        public readonly float $lightningLevel,
        /** @since v332 */
        public readonly bool $hasConfirmedPlatformLockedContent,
        public readonly bool $isMultiplayerGame,
        public readonly bool $hasLANBroadcast,
        public readonly int $xboxLiveBroadcastMode,
        /** @since v223 */
        public readonly int $platformBroadcastMode,
        public readonly bool $commandsEnabled,
        public readonly bool $isTexturePacksRequired,
        public readonly array $gameRules,
        /** @since v419 */
        public readonly Experiments $experiments,
        public readonly bool $hasBonusChestEnabled,
        public readonly bool $hasStartWithMapEnabled,
        public readonly int $defaultPlayerPermission,
        /** @since v201 */
        public readonly int $serverChunkTickRadius,
        /** @since v261 */
        public readonly bool $hasLockedBehaviorPack,
        /** @since v261 */
        public readonly bool $hasLockedResourcePack,
        /** @since v261 */
        public readonly bool $isFromLockedWorldTemplate,
        /** @since v291 */
        public readonly bool $useMsaGamertagsOnly,
        /** @since v313 */
        public readonly bool $isFromWorldTemplate,
        /** @since v313 */
        public readonly bool $isWorldTemplateOptionLocked,
        /** @since v354 */
        public bool $onlySpawnV1Villagers,
        /** @since v544 */
        public readonly bool $disablePersona,
        /** @since v544 */
        public readonly bool $disableCustomSkins,
        /** @since v567 */
        public readonly bool $muteEmoteAnnouncements,
        /** @since v388 */
        public readonly string $vanillaVersion,
        /** @since v407 */
        public readonly int $limitedWorldWidth,
        /** @since v407 */
        public readonly int $limitedWorldLength,
        /** @since v407 */
        public readonly bool $isNewNether,
        /** @since v465 */
        public readonly ?EducationUriResource $eduSharedUriResource,
        /** @since v407 */
        public readonly ?bool $experimentalGameplayOverride,
        /** @since v544 */
        public readonly int $chatRestrictionLevel,
        /** @since v544 */
        public readonly bool $disablePlayerInteractions,
        string $serverIdentifier = '',
        string $worldIdentifier = '',
        string $scenarioIdentifier = '',
        string $ownerIdentifier = '',
        int $serverEditorConnectionPolicy = 0,
        bool $allowAnonymousBlockDropsInEditorWorlds = false,
        int $editorLevelMigrationVersion = 0,
        /** @deprecated v332 */
        public readonly bool $hasTrustPlayersEnabled = false,
        /** @deprecated v332 */
        public readonly ?bool $hasXboxLiveBroadcast = null,
        /**
         * @since v223
         * @deprecated v332
         */
        public readonly ?bool $hasPlatformBroadcast = null,
        /**
         * @since v223
         * @deprecated v332
         */
        public readonly ?bool $hasXboxLiveBroadcastIntent = null
    ){
        $this->editorLevelMigrationVersion = $editorLevelMigrationVersion;
        $this->serverIdentifier = $serverIdentifier;
        $this->worldIdentifier = $worldIdentifier;
        $this->scenarioIdentifier = $scenarioIdentifier;
        $this->ownerIdentifier = $ownerIdentifier;
        $this->serverEditorConnectionPolicy = $serverEditorConnectionPolicy;
        $this->allowAnonymousBlockDropsInEditorWorlds = $allowAnonymousBlockDropsInEditorWorlds;
    }
}