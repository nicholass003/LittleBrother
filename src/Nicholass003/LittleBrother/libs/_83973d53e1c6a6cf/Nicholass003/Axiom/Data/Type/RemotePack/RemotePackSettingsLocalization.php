<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\RemotePack;

/** @since v2272 */
final class RemotePackSettingsLocalization{

    /**
     * @param array<string, string> $localizedValues
     */
    public function __construct(
        public readonly string $locKey,
        public readonly array $localizedValues
    ){}
}