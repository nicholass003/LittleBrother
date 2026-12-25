<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum LegacyTelemetryEventType : int{
    use PacketIntEnumTrait;

    case ACHIEVEMENT_AWARDED = 0;
    case ENTITY_INTERACT = 1;
    case PORTAL_BUILT = 2;
    case PORTAL_USED = 3;
    case MOB_KILLED = 4;
    case CAULDRON_USED = 5;
    case PLAYER_DEATH = 6;
    case BOSS_KILLED = 7;
    case AGENT_COMMAND = 8;
    case AGENT_CREATED = 9;
    case PATTERN_REMOVED = 10;
    case COMMAND_EXECUTED = 11;
    case FISH_BUCKETED = 12;
    /** @since v332 */
    case MOB_BORN = 13;
    /** @since v332 */
    case PET_DIED = 14;
    /** @since v354 */
    case CAULDRON_BLOCK_USED = 15;
    /** @since v354 */
    case COMPOSTER_BLOCK_USED = 16;
    /** @since v354 */
    case BELL_BLOCK_USED = 17;
    /** @since v388 */
    case ACTOR_DEFINITION = 18;
    /** @since v388 */
    case RAID_UPDATE = 19;
    /** @since v388 */
    case PLAYER_MOVEMENT_ANOMALY = 20;
    /** @since v388 */
    case PLAYER_MOVEMENT_CORRECTED = 21;
    /** @since v389 */
    case HONEY_HARVESTED = 22;
    /** @since v407 */
    case TARGET_BLOCK_HIT = 23;
    /** @since v407 */
    case PIGLIN_BARTER = 24;
    /** @since v440 */
    case COPPER_WAXED_OR_UNWAXED = 25;
    /** @since v465 */
    case CODE_BUILDER_RUNTIME_ACTION = 26;
    /** @since v471 */
    case CODE_BUILDER_SCOREBOARD = 27;
    /** @since v471 */
    case STRIDER_RIDDEN_IN_LAVA_IN_OVERWORLD = 28;
    /** @since v471 */
    case SNEAK_CLOSE_TO_SCULK_SENSOR = 29;
    /** @since v589 */
    case CAREFUL_RESTORATION = 30;
    case ITEM_USED = 31;
}