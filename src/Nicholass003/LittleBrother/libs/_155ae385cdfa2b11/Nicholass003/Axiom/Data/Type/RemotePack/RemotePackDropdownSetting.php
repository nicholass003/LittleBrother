<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\RemotePackSettingType;

/** @since v2272 */
final class RemotePackDropdownSetting extends RemotePackSetting{

    /**
     * @param list<RemotePackDropdownOption> $options
     */
    public function __construct(
        public readonly string $name,
        public readonly string $text,
        public readonly array $options,
        public readonly string $default
    ){
        parent::__construct(RemotePackSettingType::DROPDOWN);
    }
}