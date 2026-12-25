<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum StructureTemplateResponseType : int{
    use PacketIntEnumTrait;

    case FAILURE = 0;
    case EXPORT = 1;
    case QUERY = 2;
    /** @deprecated v712 */
    case IMPORT = 3;
}