<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum\ServerAuthMovementMode;

class PlayerMovementSettingsData{

    public function __construct(
        /** @since v428 */
        public readonly int $rewindHistorySize,
        /** @since v428 */
        public readonly bool $serverAuthoritativeBlockBreaking,
        /** @deprecated v818 */
        public readonly ServerAuthMovementMode $movementMode = ServerAuthMovementMode::SERVER_AUTHORITATIVE_V3
    ){}
}