<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum StructureTemplateResponseType : int{
    use PacketIntEnumTrait;

    case FAILURE = 0;
    case EXPORT = 1;
    case QUERY = 2;
    /** @deprecated v712 */
    case IMPORT = 3;
}