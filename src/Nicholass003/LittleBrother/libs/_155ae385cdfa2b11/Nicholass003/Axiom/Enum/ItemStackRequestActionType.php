<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Enum;

enum ItemStackRequestActionType : int{
    use PacketIntEnumTrait;

    case TAKE = 0;
    case PLACE = 1;
    case SWAP = 2;
    case DROP = 3;
    case DESTROY = 4;
    case CRAFTING_CONSUME_INPUT = 5;
    case CRAFTING_CREATE_SPECIFIC_RESULT = 6;
    /**
     * @since v486
     * @deprecated v712
     */
    case PLACE_INTO_BUNDLE = 7;
    /**
     * @since v486
     * @deprecated v712
     */
    case TAKE_FROM_BUNDLE = 8;
    case LAB_TABLE_COMBINE = 9;
    case BEACON_PAYMENT = 10;
    /** @since v428 */
    case MINE_BLOCK = 11;
    case CRAFTING_RECIPE = 12;
    case CRAFTING_RECIPE_AUTO = 13;
    case CREATIVE_CREATE = 14;
    /** @since v422 */
    case CRAFTING_RECIPE_OPTIONAL = 15;
    /** @since v471 */
    case CRAFTING_GRINDSTONE = 16;
    /** @since v471 */
    case CRAFTING_LOOM = 17;
    case CRAFTING_NON_IMPLEMENTED_DEPRECATED_ASK_TY_LAING = 18;
    case CRAFTING_RESULTS_DEPRECATED_ASK_TY_LAING = 19;
    /** @since v2225 */
    case CRAFTING_RESERVED = 20;
    /** @since v2259 */
    case CRAFTING_DISC_PRESS = 21;
}