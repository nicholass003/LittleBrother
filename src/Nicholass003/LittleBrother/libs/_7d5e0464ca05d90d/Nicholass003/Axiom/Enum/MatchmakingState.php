<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum MatchmakingState : string{
    use OrdinalEnumTrait;

    case IDLE = "Idle";
    case MATCHMAKING = "Matchmaking";
    case MATCH_FOUND = "MatchFound";
    case CANCELED = "Canceled";
    case PLAYER_LEFT_PARTY = "PlayerLeftParty";
    case PLAYER_LEFT_SERVER = "PlayerLeftServer";
    case SERVER_SHUTDOWN = "ServerShutdown";
    case TIMED_OUT = "TimedOut";
    case REQUEUE_AS_PARTY = "RequeueAsParty";
}