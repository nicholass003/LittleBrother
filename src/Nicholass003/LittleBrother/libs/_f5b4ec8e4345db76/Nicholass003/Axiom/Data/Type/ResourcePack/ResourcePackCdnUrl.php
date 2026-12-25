<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack;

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