<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Enum;

enum ClientboundDebugRendererType : string{
    use OrdinalEnumTrait;

    case INVALID = "invalid";
    case CLEAR = "cleardebugmarkers";
    case ADD_CUBE = "adddebugmarkercube";
}