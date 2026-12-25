<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Chat;

/** @since v2259 */
class ChatFormatting{

    public function __construct(
        public readonly ?string $namePrefix = null,
        public readonly ?string $namePostfix = null,
        public readonly ?string $messagePrefix = null,
        public readonly ?string $messagePostfix = null
    ){}
}