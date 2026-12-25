<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum PartyDestinationCookieIntent : string{
    use OrdinalEnumTrait;

    case NOTIFY = "notify";
    case OPT_IN = "optin";
    case OPT_OUT = "optout";
}