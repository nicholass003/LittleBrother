<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum AttributeValueType : int{
    use PacketIntEnumTrait;

    case BOOL = 0;
    case FLOAT = 1;
    case COLOR = 2;
    /** @since v2259 */
    case STRING = 3;
    /** @since v2272 */
    case LIGHTING = 4;
    /** @since v2272 */
    case ATMOSPHERE = 5;
}