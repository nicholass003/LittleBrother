<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Chat;

/** @since v2259 */
class SignedChat{

    public function __construct(
        public readonly string $keyId,
        public readonly string $senderId,
        public readonly string $messageId,
        public readonly string $scanText,
        public readonly string $redactedText,
        public readonly string $authorName,
        public readonly string $signature
    ){}
}