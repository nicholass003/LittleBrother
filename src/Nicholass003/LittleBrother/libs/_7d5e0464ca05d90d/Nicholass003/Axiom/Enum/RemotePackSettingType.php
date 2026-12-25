<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

/** @since v2272 */
enum RemotePackSettingType : string{
    use OrdinalEnumTrait;

    case LABEL = "label";
    case SLIDER = "slider";
    case TOGGLE = "toggle";
    case DROPDOWN = "dropdown";
    case MULTI_SELECT = "multiselect";
}