<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_21abfede6e691de8\Nicholass003\Axiom\Enum\PlayerListType;

class PlayerListEntry{

    /** @since v2168 */
    public readonly PlayerListType $type;

    public function __construct(
        public readonly string $uuid,
        public readonly ?int $actorUniqueId = null,
        public readonly ?string $username = null,
        public readonly ?string $xboxUserId = null,
        public readonly ?string $platformChatId = null,
        public readonly ?int $buildPlatform = null,
        public readonly ?SkinData $skinData = null,
        public readonly ?bool $isTeacher = null,
        public readonly ?bool $isHost = null,
        public readonly ?bool $isSubClient = null,
        public readonly ?int $color = null,
        public readonly ?bool $skinVerified = null,
        PlayerListType $type = PlayerListType::REMOVE,
        /** @since v2225 (before v2225 the PlayFab id lives in SkinData::$playFabId) */
        public readonly ?string $playFabId = null
    ){
        $this->type = $type;
    }
}