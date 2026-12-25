<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum CommandOriginType : string{
    use OrdinalEnumTrait;

    case PLAYER = "player";
    case BLOCK = "commandblock";
    case MINECART_BLOCK = "minecartcommandblock";
    case DEV_CONSOLE = "devconsole";
    case TEST = "test";
    case AUTOMATION_PLAYER = "automationplayer";
    case CLIENT_AUTOMATION = "clientautomation";
    case DEDICATED_SERVER = "dedicatedserver";
    case ENTITY = "entity";
    case VIRTUAL = "virtual";
    case GAME_ARGUMENT = "gameargument";
    case ENTITY_SERVER = "entityserver";
    case PRECOMPILED = "precompiled";
    case GAME_DIRECTOR_ENTITY_SERVER = "gamedirectorentityserver";
    case SCRIPTING = "scripting";
    case EXECUTE_CONTEXT = "executecontext";
}