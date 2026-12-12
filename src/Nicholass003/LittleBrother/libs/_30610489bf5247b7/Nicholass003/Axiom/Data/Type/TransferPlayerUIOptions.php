<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_30610489bf5247b7\Nicholass003\Axiom\Data\Type;

/** @since v2259 */
class TransferPlayerUIOptions{

    public function __construct(
        public readonly ?string $titleText = null,
        public readonly ?string $bodyText = null,
        public readonly ?bool $titleVisible = null,
        public readonly ?bool $bodyVisible = null,
        public readonly ?string $cancelButtonText = null,
        public readonly ?bool $cancelButtonVisible = null,
        public readonly ?float $cancelButtonDelaySeconds = null
    ){}
}