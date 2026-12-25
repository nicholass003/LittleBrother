<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\PlayerListType;

class PlayerListEntry{

    /** @since v2168 */
    public readonly PlayerListType $type;

    public function __construct(
        public readonly string $uuid,
        public readonly ?int $actorUniqueId = null,
        public readonly ?string $username = null,
        public readonly ?string $xboxUserId = null,
        /** @since v223 */
        public readonly ?string $platformChatId = null,
        /** @since v388 */
        public readonly ?int $buildPlatform = null,
        public readonly ?SkinData $skinData = null,
        /** @since v388 */
        public readonly ?bool $isTeacher = null,
        /** @since v388 */
        public readonly ?bool $isHost = null,
        /** @since v649 */
        public readonly ?bool $isSubClient = null,
        /** @since v800 */
        public readonly ?int $color = null,
        /** @since v390 */
        public readonly ?bool $skinVerified = null,
        PlayerListType $type = PlayerListType::REMOVE,
        /** @since v2225 */
        public readonly ?string $playFabId = null,
        /**
         * @since v223
         * @deprecated v291
         */
        public readonly ?string $thirdPartyName = null,
        /**
         * @since v223
         * @deprecated v291
         */
        public readonly ?int $platformId = null
    ){
        $this->type = $type;
    }
}