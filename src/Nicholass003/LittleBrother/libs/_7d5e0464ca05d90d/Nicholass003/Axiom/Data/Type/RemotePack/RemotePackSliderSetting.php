<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\RemotePack;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum\RemotePackSettingType;

/** @since v2272 */
final class RemotePackSliderSetting extends RemotePackSetting{

    public function __construct(
        public readonly string $name,
        public readonly string $text,
        public readonly float $min,
        public readonly float $max,
        public readonly float $step,
        public readonly float $default
    ){
        parent::__construct(RemotePackSettingType::SLIDER);
    }
}