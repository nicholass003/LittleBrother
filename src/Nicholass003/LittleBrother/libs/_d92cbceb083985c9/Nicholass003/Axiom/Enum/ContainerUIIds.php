<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_d92cbceb083985c9\Nicholass003\Axiom\Enum;

enum ContainerUIIds : int{

    case NONE = -9;
    case INVENTORY = -1;
    case CONTAINER = 0;
    case WORKBENCH = 1;
    case FURNACE = 2;
    case ENCHANTMENT = 3;
    case BREWING_STAND = 4;
    case ANVIL = 5;
    case DISPENSER = 6;
    case DROPPER = 7;
    case HOPPER = 8;
    case CAULDRON = 9;
    case MINECART_CHEST = 10;
    case MINECART_HOPPER = 11;
    case HORSE = 12;
    case BEACON = 13;
    case STRUCTURE_EDITOR = 14;
    case TRADING = 15;
    case COMMAND_BLOCK = 16;
    case JUKEBOX = 17;
    case ARMOR = 18;
    case HAND = 19;
    case COMPOUND_CREATOR = 20;
    case ELEMENT_CONSTRUCTOR = 21;
    case MATERIAL_REDUCER = 22;
    case LAB_TABLE = 23;
    case LOOM = 24;
    case LECTERN = 25;
    case GRINDSTONE = 26;
    case BLAST_FURNACE = 27;
    case SMOKER = 28;
    case STONECUTTER = 29;
    case CARTOGRAPHY = 30;
    case HUD = 31;
    case JIGSAW = 32;
    case SMITHING_TABLE = 33;
    case CHEST_BOAT = 34;
    case DECORATED_POT = 35;
    case CRAFTER = 36;
    case DYNAMIC = 63;
    case RECIPE_FOOD_CONTAINER = 64;
    case RECIPE_BLOCKS_CONTAINER = 65;
    case RECIPE_FURNACE_ITEMS_CONTAINER = 66;
    /** @since v2225 */
    case DISC_PRESS_BLOCK_CONTAINER = 67;
    /** @since v2225 */
    case DISC_PRESS_DYE_CONTAINER = 68;
    /** @since v2225 */
    case DISC_PRESS_DISC_CONTAINER = 69;
    /** @since v2225 */
    case DISC_PRESS_RESULT_PREVIEW_CONTAINER = 70;
    /** @since v2259 */
    case VIRTUAL_CONTAINER = 71;

    /** @deprecated v2259 */
    public const RESERVED_CONTAINER_A = self::DISC_PRESS_BLOCK_CONTAINER;
    /** @deprecated v2259 */
    public const RESERVED_CONTAINER_B = self::DISC_PRESS_DYE_CONTAINER;
    /** @deprecated v2259 */
    public const RESERVED_CONTAINER_C = self::DISC_PRESS_DISC_CONTAINER;
    /** @deprecated v2259 */
    public const RESERVED_CONTAINER_D = self::DISC_PRESS_RESULT_PREVIEW_CONTAINER;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::NONE;
    }
}