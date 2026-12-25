<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type;

/** @since v2259 */
class ManagedChatJoinInfo{

    public function __construct(
        public readonly bool $enabled,
        /** @since v2272 */
        public readonly bool $globalChatEnabled = false
    ){}
}