<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\CodeBuilderSourceCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\ContainerCloseCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\Serializer\Recipe\ShapedRecipeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\Serializer\Recipe\ShapelessRecipeSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\TextCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v671\TickSyncCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Recipe\ShapelessRecipe;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AwardAchievementPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\CodeBuilderSourcePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ContainerClosePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\TextPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\TickSyncPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol671 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol685::buildCodecType()->fork();
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        $codec->override(ShapedRecipe::class, new ShapedRecipeSerializer());
        $codec->override(ShapelessRecipe::class, new ShapelessRecipeSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol685::build()->fork(ProtocolVersion::v671, $mc?->__toString() ?? "1.20.80")
            ->remove(AwardAchievementPacket::ID)
            ->register(TickSyncPacket::ID, new TickSyncCodec())
            ->override(CodeBuilderSourcePacket::ID, new CodeBuilderSourceCodec())
            ->override(ContainerClosePacket::ID, new ContainerCloseCodec())
            ->override(TextPacket::ID, new TextCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}