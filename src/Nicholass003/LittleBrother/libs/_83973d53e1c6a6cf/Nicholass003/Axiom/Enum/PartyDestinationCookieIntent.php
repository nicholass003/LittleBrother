<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum PartyDestinationCookieIntent : string{
    use OrdinalEnumTrait;

    case NOTIFY = "notify";
    case OPT_IN = "optin";
    case OPT_OUT = "optout";
}