<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum PartyDestinationCookieIntent : string{
    use OrdinalEnumTrait;

    case NOTIFY = "notify";
    case OPT_IN = "optin";
    case OPT_OUT = "optout";
}