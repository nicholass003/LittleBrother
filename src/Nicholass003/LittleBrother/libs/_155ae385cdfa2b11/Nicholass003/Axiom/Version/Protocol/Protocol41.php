<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\AddEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\AddItemEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\AdventureSettingsCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\AnimateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\BatchCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\ContainerCloseCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\ContainerOpenCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\ContainerSetContentCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\ContainerSetDataCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\ContainerSetSlotCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\CraftingDataCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\CraftingEventCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\DisconnectCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\DropItemCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\EntityEventCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\FullChunkDataCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\InteractCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\LoginCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\MobArmorEquipmentCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\MobEquipmentCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\MoveEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\MovePlayerCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\PlayerActionCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\PlayerListCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\PlayStatusCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\RemoveBlockCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\RemoveEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\RemovePlayerCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\RespawnCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\EntityMetadataSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\EntityMovementSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\ItemStackSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\PlayerListEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\RecipeEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\ShapedRecipeSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\Serializer\ShapelessRecipeSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\SetDifficultyCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\SetEntityDataCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\SetHealthCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\SetSpawnPositionCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\SetTimeCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\StartGameCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\TakeItemEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\TextCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\UpdateBlockCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v41\UseItemCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\EntityMetadata;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\EntityMovement;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\PlayerListEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\RecipeEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Legacy\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Legacy\PacketIds;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol41 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = new CodecType();
        $codec->register(ItemStack::class, new ItemStackSerializer());
        $codec->register(EntityMetadata::class, new EntityMetadataSerializer());
        $codec->register(EntityMovement::class, new EntityMovementSerializer());
        $codec->register(PlayerListEntry::class, new PlayerListEntrySerializer());
        $codec->register(RecipeEntry::class, new RecipeEntrySerializer());
        $codec->register(ShapelessRecipe::class, new ShapelessRecipeSerializer());
        $codec->register(ShapedRecipe::class, new ShapedRecipeSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return CodecBuilder::create(ProtocolVersion::v41, $mc?->__toString() ?? "0.14.0", self::buildCodecType())
            ->register(PacketIds::LOGIN, new LoginCodec())
            ->register(PacketIds::PLAY_STATUS, new PlayStatusCodec())
            ->register(PacketIds::DISCONNECT, new DisconnectCodec())
            ->register(PacketIds::BATCH, new BatchCodec())
            ->register(PacketIds::TEXT, new TextCodec())
            ->register(PacketIds::START_GAME, new StartGameCodec())
            ->register(PacketIds::SET_TIME, new SetTimeCodec())
            ->register(PacketIds::SET_SPAWN_POSITION, new SetSpawnPositionCodec())
            ->register(PacketIds::SET_HEALTH, new SetHealthCodec())
            ->register(PacketIds::SET_DIFFICULTY, new SetDifficultyCodec())
            ->register(PacketIds::CONTAINER_SET_CONTENT, new ContainerSetContentCodec())
            ->register(PacketIds::FULL_CHUNK_DATA, new FullChunkDataCodec())
            ->register(PacketIds::ADVENTURE_SETTINGS, new AdventureSettingsCodec())
            ->register(PacketIds::RESPAWN, new RespawnCodec())
            ->register(PacketIds::MOVE_PLAYER, new MovePlayerCodec())
            ->register(PacketIds::PLAYER_ACTION, new PlayerActionCodec())
            ->register(PacketIds::ANIMATE, new AnimateCodec())
            ->register(PacketIds::CONTAINER_SET_SLOT, new ContainerSetSlotCodec())
            ->register(PacketIds::MOB_ARMOR_EQUIPMENT, new MobArmorEquipmentCodec())
            ->register(PacketIds::REMOVE_BLOCK, new RemoveBlockCodec())
            ->register(PacketIds::ADD_PLAYER, new AddPlayerCodec())
            ->register(PacketIds::REMOVE_PLAYER, new RemovePlayerCodec())
            ->register(PacketIds::PLAYER_LIST, new PlayerListCodec())
            ->register(PacketIds::MOVE_ENTITY, new MoveEntityCodec())
            ->register(PacketIds::SET_ENTITY_DATA, new SetEntityDataCodec())
            ->register(PacketIds::UPDATE_BLOCK, new UpdateBlockCodec())
            ->register(PacketIds::USE_ITEM, new UseItemCodec())
            ->register(PacketIds::REMOVE_ENTITY, new RemoveEntityCodec())
            ->register(PacketIds::ADD_ITEM_ENTITY, new AddItemEntityCodec())
            ->register(PacketIds::TAKE_ITEM_ENTITY, new TakeItemEntityCodec())
            ->register(PacketIds::MOB_EQUIPMENT, new MobEquipmentCodec())
            ->register(PacketIds::DROP_ITEM, new DropItemCodec())
            ->register(PacketIds::INTERACT, new InteractCodec())
            ->register(PacketIds::ADD_ENTITY, new AddEntityCodec())
            ->register(PacketIds::CONTAINER_OPEN, new ContainerOpenCodec())
            ->register(PacketIds::CONTAINER_CLOSE, new ContainerCloseCodec())
            ->register(PacketIds::CONTAINER_SET_DATA, new ContainerSetDataCodec())
            ->register(PacketIds::CRAFTING_DATA, new CraftingDataCodec())
            ->register(PacketIds::CRAFTING_EVENT, new CraftingEventCodec())
            ->register(PacketIds::ENTITY_EVENT, new EntityEventCodec());
    }
}