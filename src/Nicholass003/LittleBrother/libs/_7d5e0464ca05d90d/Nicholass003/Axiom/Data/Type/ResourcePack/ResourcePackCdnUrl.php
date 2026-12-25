<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack;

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