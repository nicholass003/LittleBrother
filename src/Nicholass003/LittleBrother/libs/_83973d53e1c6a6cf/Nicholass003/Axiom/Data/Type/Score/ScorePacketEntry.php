<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Score;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum\ScorePacketEntryType;

class ScorePacketEntry{

    public function __construct(
        /** @since v291 */
        public readonly int $scoreboardId,
        public readonly ?string $objectiveName,
        public readonly int $score,
        /** @since v291 */
        public readonly ?ScorePacketEntryType $type = null,
        /** @since v291 */
        public readonly ?int $actorUniqueId = null,
        /** @since v291 */
        public readonly ?string $customName = null,
        /** @deprecated v291 */
        public readonly ?string $uuid = null
    ){
        if($type !== null){
            if($type === ScorePacketEntryType::CHANGE_PLAYER || $type === ScorePacketEntryType::CHANGE_ENTITY){
                if($actorUniqueId === null){
                    throw new \InvalidArgumentException("ActorUniqueId required for player/entity type");
                }
            }elseif($type === ScorePacketEntryType::CHANGE_FAKE_PLAYER){
                if($customName === null){
                    throw new \InvalidArgumentException("CustomName required for fake player type");
                }
            }
        }
    }
}