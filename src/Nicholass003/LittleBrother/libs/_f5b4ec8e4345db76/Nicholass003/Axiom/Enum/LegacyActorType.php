<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Enum;

use InvalidArgumentException;
use function strtolower;

/** @deprecated v313 */
enum LegacyActorType : int{
    use PacketIntEnumTrait;

    case CHICKEN = 10;
    case COW = 11;
    case PIG = 12;
    case SHEEP = 13;
    case WOLF = 14;
    case VILLAGER = 15;
    case MOOSHROOM = 16;
    case SQUID = 17;
    case RABBIT = 18;
    case BAT = 19;
    case IRON_GOLEM = 20;
    case SNOW_GOLEM = 21;
    case OCELOT = 22;
    case HORSE = 23;
    case DONKEY = 24;
    case MULE = 25;
    case SKELETON_HORSE = 26;
    case ZOMBIE_HORSE = 27;
    case POLAR_BEAR = 28;
    case LLAMA = 29;
    case PARROT = 30;
    case DOLPHIN = 31;
    case ZOMBIE = 32;
    case CREEPER = 33;
    case SKELETON = 34;
    case SPIDER = 35;
    case ZOMBIE_PIGMAN = 36;
    case SLIME = 37;
    case ENDERMAN = 38;
    case SILVERFISH = 39;
    case CAVE_SPIDER = 40;
    case GHAST = 41;
    case MAGMA_CUBE = 42;
    case BLAZE = 43;
    case ZOMBIE_VILLAGER = 44;
    case WITCH = 45;
    case STRAY = 46;
    case HUSK = 47;
    case WITHER_SKELETON = 48;
    case GUARDIAN = 49;
    case ELDER_GUARDIAN = 50;
    case NPC = 51;
    case WITHER = 52;
    case ENDER_DRAGON = 53;
    case SHULKER = 54;
    case ENDERMITE = 55;
    case AGENT = 56;
    case VINDICATOR = 57;
    case PHANTOM = 58;
    case ARMOR_STAND = 61;
    case TRIPOD_CAMERA = 62;
    case PLAYER = 63;
    case ITEM = 64;
    case TNT = 65;
    case FALLING_BLOCK = 66;
    case MOVING_BLOCK = 67;
    case XP_BOTTLE = 68;
    case XP_ORB = 69;
    case EYE_OF_ENDER_SIGNAL = 70;
    case ENDER_CRYSTAL = 71;
    case FIREWORKS_ROCKET = 72;
    case THROWN_TRIDENT = 73;
    case TURTLE = 74;
    case CAT = 75;
    case SHULKER_BULLET = 76;
    case FISHING_HOOK = 77;
    case CHALKBOARD = 78;
    case DRAGON_FIREBALL = 79;
    case ARROW = 80;
    case SNOWBALL = 81;
    case EGG = 82;
    case PAINTING = 83;
    case MINECART = 84;
    case FIREBALL = 85;
    case SPLASH_POTION = 86;
    case ENDER_PEARL = 87;
    case LEASH_KNOT = 88;
    case WITHER_SKULL = 89;
    case BOAT = 90;
    case WITHER_SKULL_DANGEROUS = 91;
    case LIGHTNING_BOLT = 93;
    case SMALL_FIREBALL = 94;
    case AREA_EFFECT_CLOUD = 95;
    case HOPPER_MINECART = 96;
    case TNT_MINECART = 97;
    case CHEST_MINECART = 98;
    case COMMAND_BLOCK_MINECART = 100;
    case LINGERING_POTION = 101;
    case LLAMA_SPIT = 102;
    case EVOCATION_FANG = 103;
    case EVOCATION_ILLAGER = 104;
    case VEX = 105;
    case ICE_BOMB = 106;
    case BALLOON = 107;
    case PUFFERFISH = 108;
    case SALMON = 109;
    case DROWNED = 110;
    case TROPICALFISH = 111;
    case COD = 112;
    case PANDA = 113;

    public static function fromIdentifier(string $identifier) : self{
        foreach(self::cases() as $case){
            if($case->toIdentifier() === $identifier){
                return $case;
            }
        }
        throw new InvalidArgumentException("Actor type $identifier has no numeric id");
    }

    public function toIdentifier() : string{
        return "minecraft:" . strtolower($this->name);
    }
}