<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Enum;

enum StructureTemplateRequestType : int{
    use PacketIntEnumTrait;

    case NONE = 0;
    case EXPORT_FROM_SAVE_MODE = 1;
    case EXPORT_FROM_LOAD_MODE = 2;
    case QUERY_SAVED_STRUCTURE = 3;
    /** @deprecated v712 */
    case IMPORT = 4;
}