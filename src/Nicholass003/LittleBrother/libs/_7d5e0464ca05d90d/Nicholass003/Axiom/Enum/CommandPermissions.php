<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum CommandPermissions : string{
    use OrdinalEnumTrait;

    case NORMAL = "any";
    case OPERATOR = "gamedirectors";
    case AUTOMATION = "admin";
    case HOST = "host";
    case OWNER = "owner";
    case INTERNAL = "internal";
}