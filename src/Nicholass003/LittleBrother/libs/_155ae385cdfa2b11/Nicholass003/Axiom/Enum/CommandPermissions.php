<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum CommandPermissions : string{
    use OrdinalEnumTrait;

    case NORMAL = "any";
    case OPERATOR = "gamedirectors";
    case AUTOMATION = "admin";
    case HOST = "host";
    case OWNER = "owner";
    case INTERNAL = "internal";
}