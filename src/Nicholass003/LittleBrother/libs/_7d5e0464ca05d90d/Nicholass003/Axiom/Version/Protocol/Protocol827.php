<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v827\GameRulesChangedCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v827\PlayerArmorDamageCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v827\Serializer\Biome\BiomeClimateDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v827\Serializer\Biome\BiomeDefinitionChunkGenDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v827\Serializer\Biome\BiomeDefinitionDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Biome\BiomeDefinitionData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Biome\ChunkGen\BiomeClimateData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Biome\ChunkGen\BiomeDefinitionChunkGenData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\GameRulesChangedPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerArmorDamagePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ServerboundPackSettingChangePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol827 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol844::buildCodecType()->fork();
        $codec->override(BiomeDefinitionData::class, new BiomeDefinitionDataSerializer());
        $codec->override(BiomeClimateData::class, new BiomeClimateDataSerializer());
        $codec->override(BiomeDefinitionChunkGenData::class, new BiomeDefinitionChunkGenDataSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol844::build()->fork(ProtocolVersion::v827, $mc?->__toString() ?? "1.21.100")
            ->remove(ServerboundPackSettingChangePacket::ID)
            ->override(GameRulesChangedPacket::ID, new GameRulesChangedCodec())
            ->override(PlayerArmorDamagePacket::ID, new PlayerArmorDamageCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}