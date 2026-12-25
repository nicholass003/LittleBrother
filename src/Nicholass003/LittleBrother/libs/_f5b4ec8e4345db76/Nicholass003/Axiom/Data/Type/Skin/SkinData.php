<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Skin;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\Common\Color;

class SkinData{

    /**
     * @param SkinAnimation[] $animations
     * @param PersonaSkinPiece[] $personaPieces
     * @param PersonaPieceTintColor[] $pieceTintColors
     */
    public function __construct(
        public readonly string $skinId,
        /** @since v428 */
        public readonly string $playFabId,
        public readonly string $resourcePatch,
        public readonly SkinImage $skinImage,
        /** @since v388 */
        public readonly array $animations,
        public readonly SkinImage $capeImage,
        public readonly string $geometryData,
        /** @since v465 */
        public readonly string $geometryDataEngineVersion,
        /** @since v388 */
        public readonly string $animationData,
        /** @since v388 */
        public readonly string $capeId,
        /** @since v388 */
        public readonly string $fullSkinId,
        /** @since v390 */
        public readonly string $armSize,
        /** @since v390 */
        public readonly ?Color $skinColor,
        /** @since v390 */
        public readonly array $personaPieces,
        /** @since v390 */
        public readonly array $pieceTintColors,
        /** @since v274 */
        public readonly bool $isPremium,
        /** @since v388 */
        public readonly bool $isPersona,
        /** @since v388 */
        public readonly bool $isPersonaCapeOnClassic,
        /** @since v465 */
        public readonly bool $isPrimaryUser,
        /** @since v568 */
        public readonly bool $isOverride,
        public readonly bool $isVerified,
            /** @since v2168 */
            public readonly string $trustedSkinFlag = '',
            /** @since v2168 */
            public readonly string $profileHash = ''
        ){}
}