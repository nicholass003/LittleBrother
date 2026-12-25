<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum LegacyTelemetryDataType : int{
    use PacketIntEnumTrait;

    case ACHIEVEMENT = 0;
    case INTERACTION = 1;
    case PORTAL_CREATED = 2;
    case PORTAL_USED = 3;
    case MOB_KILLED = 4;
    case CAULDRON_USED = 5;
    case PLAYER_DIED = 6;
    case BOSS_KILLED = 7;
    case SLASH_COMMAND = 8;
    case MOB_BORN = 9;
    case POI_CAULDRON_USED = 10;
    case COMPOSTER_USED = 11;
    case BELL_USED = 12;
    case ACTOR_DEFINITION = 13;
    case RAID_UPDATE = 14;
    case TARGET_BLOCK_HIT = 15;
    case PIGLIN_BARTER = 16;
    case COPPER_WAXED_OR_UNWAXED = 17;
    case CODE_BUILDER_RUNTIME_ACTION = 18;
    case CODE_BUILDER_SCOREBOARD = 19;
    case ITEM_USED = 20;
    case EMPTY = 21;
}