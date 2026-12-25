<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\ResourcePack;

/**
 * @since v618
 * @deprecated v748
 */
class ResourcePackCdnUrl{

    public function __construct(
        public readonly string $packIdAndVersion,
        public readonly string $url
    ){}
}