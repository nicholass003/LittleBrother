<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ResourcePack;

class ResourcePackInfoEntry{

    public function __construct(
        public readonly string $packId,
        public readonly string $version,
        public readonly int $sizeBytes,
        public readonly string $encryptionKey,
        public readonly string $subPackName,
        /** @since v282 */
        public readonly string $contentId,
        /** @since v332 */
        public readonly bool $hasScripts,
        /** @since v712 */
        public readonly bool $isAddonPack,
        /** @since v422 */
        public readonly bool $isRtxCapable,
        /** @since v748 */
        public readonly string $cdnUrl
    ){}
}