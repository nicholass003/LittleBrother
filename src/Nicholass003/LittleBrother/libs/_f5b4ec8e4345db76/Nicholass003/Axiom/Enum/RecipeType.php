<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

enum RecipeType : int{
    use PacketIntEnumTrait;

    case SHAPELESS = 0;
    case SHAPED = 1;
    case FURNACE = 2;
    case FURNACE_DATA = 3;
    case MULTI = 4;
    case USER_DATA_SHAPELESS = 5;
    case SHAPELESS_CHEMISTRY = 6;
    case SHAPED_CHEMISTRY = 7;
    /** @since v567 */
    case SMITHING_TRANSFORM = 8;
    /** @since v582 */
    case SMITHING_TRIM = 9;
}