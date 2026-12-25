<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\RemotePackSettingType;

/** @since v2272 */
final class RemotePackLabelSetting extends RemotePackSetting{

    public function __construct(
        public readonly string $text
    ){
        parent::__construct(RemotePackSettingType::LABEL);
    }
}