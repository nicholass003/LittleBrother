<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum ClientboundDebugRendererType : string{
    use OrdinalEnumTrait;

    case INVALID = "invalid";
    case CLEAR = "cleardebugmarkers";
    case ADD_CUBE = "adddebugmarkercube";
}