<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\RemotePack;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\RemotePackSettingType;

/** @since v2272 */
abstract class RemotePackSetting{

    public function __construct(
        public readonly RemotePackSettingType $type
    ){}
}