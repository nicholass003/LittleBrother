<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum OverrideUpdateType : string{
    use OrdinalEnumTrait;

    case CLEAR_OVERRIDES = "clearoverrides";
    case REMOVE_OVERRIDE = "removeoverride";
    case SET_INT_OVERRIDE = "setintoverride";
    case SET_FLOAT_OVERRIDE = "setfloatoverride";
}