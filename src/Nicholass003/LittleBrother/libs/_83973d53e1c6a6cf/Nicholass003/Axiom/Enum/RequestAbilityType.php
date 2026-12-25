<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum RequestAbilityType : int{
    use PacketIntEnumTrait;

    case BUILD = 0;
    case MINE = 1;
    case DOORS_AND_SWITCHES = 2;
    case OPEN_CONTAINERS = 3;
    case ATTACK_PLAYERS = 4;
    case ATTACK_MOBS = 5;
    case OPERATOR = 6;
    case TELEPORT = 7;
    case INVULNERABLE = 8;
    case FLYING = 9;
    case ALLOW_FLIGHT = 10;
    case INFINITE_RESOURCES = 11;
    case LIGHTNING = 12;
    case FLY_SPEED = 13;
    case WALK_SPEED = 14;
    case MUTED = 15;
    case WORLD_BUILDER = 16;
    case NOCLIP = 17;
    case PRIVILEGED_BUILDER = 18;
    case VERTICAL_FLY_SPEED = 19;
}