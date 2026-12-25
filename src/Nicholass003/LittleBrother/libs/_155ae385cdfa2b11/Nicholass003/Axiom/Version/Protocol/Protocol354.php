<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\AddPaintingCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\CommandBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\LevelChunkCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\ResourcePackDataInfoCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\Serializer\LegacyBlockPaletteEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\Serializer\MetadataEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\Serializer\Recipe\RecipeIngredientSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\Serializer\Recipe\ShapedRecipeSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\Serializer\Recipe\ShapelessRecipeSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\StartGameCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\StructureBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v354\VideoStreamConnectCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\LegacyBlockPaletteEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\RecipeIngredient;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\AddEntityPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\AddPaintingPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientCacheBlobStatusPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientCacheMissResponsePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientCacheStatusPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\CommandBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\LecternUpdatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\LevelChunkPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\LevelEventGenericPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\MapCreateLockedCopyPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\OnScreenTextureAnimationPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\RemoveEntityPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ResourcePackDataInfoPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StartGamePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StructureBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StructureTemplateDataRequestPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StructureTemplateDataResponsePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\UpdateBlockPropertiesPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\VideoStreamConnectPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol354 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol361::buildCodecType()->fork();
        $codec->override(RecipeIngredient::class, new RecipeIngredientSerializer());
        $codec->override(ShapedRecipe::class, new ShapedRecipeSerializer());
        $codec->override(ShapelessRecipe::class, new ShapelessRecipeSerializer());
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        $codec->override(LegacyBlockPaletteEntry::class, new LegacyBlockPaletteEntrySerializer());
        $codec->override(MetadataEntry::class, new MetadataEntrySerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol361::build()->fork(ProtocolVersion::v354, $mc?->__toString() ?? "1.11.0")
            ->remove(LevelEventGenericPacket::ID)
            ->remove(AddEntityPacket::ID)
            ->remove(RemoveEntityPacket::ID)
            ->remove(ClientCacheStatusPacket::ID)
            ->remove(StructureTemplateDataRequestPacket::ID)
            ->remove(StructureTemplateDataResponsePacket::ID)
            ->remove(UpdateBlockPropertiesPacket::ID)
            ->remove(ClientCacheBlobStatusPacket::ID)
            ->remove(ClientCacheMissResponsePacket::ID)
            ->override(VideoStreamConnectPacket::ID, new VideoStreamConnectCodec())
            ->override(LevelChunkPacket::ID, new LevelChunkCodec())
            ->override(AddPaintingPacket::ID, new AddPaintingCodec())
            ->override(CommandBlockUpdatePacket::ID, new CommandBlockUpdateCodec())
            ->override(ResourcePackDataInfoPacket::ID, new ResourcePackDataInfoCodec())
            ->override(StartGamePacket::ID, new StartGameCodec())
            ->override(StructureBlockUpdatePacket::ID, new StructureBlockUpdateCodec())
            ->overrideCodecType(self::buildCodecType())
            ->remap(LecternUpdatePacket::ID, 124)
            ->remap(VideoStreamConnectPacket::ID, 125)
            ->remap(MapCreateLockedCopyPacket::ID, 126)
            ->remap(OnScreenTextureAnimationPacket::ID, 127);
    }
}