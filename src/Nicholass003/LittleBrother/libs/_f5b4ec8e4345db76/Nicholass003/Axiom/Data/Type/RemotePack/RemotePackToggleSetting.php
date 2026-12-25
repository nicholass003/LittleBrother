<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\RemotePack;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum\RemotePackSettingType;

/** @since v2272 */
final class RemotePackToggleSetting extends RemotePackSetting{

    public function __construct(
        public readonly string $name,
        public readonly string $text,
        public readonly bool $default
    ){
        parent::__construct(RemotePackSettingType::TOGGLE);
    }
}