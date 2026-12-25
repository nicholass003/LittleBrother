<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\RemotePack;

/** @since v2272 */
final class RemotePackSettingsPack{

    /**
     * @param list<RemotePackSetting> $settingsDef
     * @param array<string, float|bool|string|list<string>> $settingsValues
     * @param list<RemotePackSettingsLocalization> $localizationKeys
     */
    public function __construct(
        public readonly string $packId,
        public readonly string $packVersion,
        public readonly string $contentId,
        public readonly string $name,
        public readonly string $description,
        public readonly bool $isMarketplaceItem,
        public readonly bool $isPlatformLocked,
        public readonly bool $isAddon,
        public readonly array $settingsDef,
        public readonly array $settingsValues,
        public readonly array $localizationKeys
    ){}
}