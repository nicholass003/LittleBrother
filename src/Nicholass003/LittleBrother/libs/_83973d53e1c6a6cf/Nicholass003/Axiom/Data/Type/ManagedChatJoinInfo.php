<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

/** @since v2259 */
class ManagedChatJoinInfo{

    public function __construct(
        public readonly bool $enabled,
        /** @since v2272 */
        public readonly bool $globalChatEnabled = false
    ){}
}