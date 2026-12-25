<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Chat;

/** @since v2259 */
class ChatFormatting{

    public function __construct(
        public readonly ?string $namePrefix = null,
        public readonly ?string $namePostfix = null,
        public readonly ?string $messagePrefix = null,
        public readonly ?string $messagePostfix = null
    ){}
}