<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\CorrectPlayerMovePredictionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\FilterTextCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\LegacyTelemetryEventCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\ResourcePackStackCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\Serializer\Recipe\ShapedRecipeSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v662\UpdatePlayerGameTypeCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Recipe\ShapedRecipe;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\CorrectPlayerMovePredictionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\FilterTextPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LegacyTelemetryEventPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ResourcePackStackPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\UpdatePlayerGameTypePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol662 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol671::buildCodecType()->fork();
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        $codec->override(ShapedRecipe::class, new ShapedRecipeSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol671::build()->fork(ProtocolVersion::v662, $mc?->__toString() ?? "1.20.70")
            ->register(FilterTextPacket::ID, new FilterTextCodec())
            ->override(LegacyTelemetryEventPacket::ID, new LegacyTelemetryEventCodec())
            ->override(ResourcePackStackPacket::ID, new ResourcePackStackCodec())
            ->override(UpdatePlayerGameTypePacket::ID, new UpdatePlayerGameTypeCodec())
            ->override(CorrectPlayerMovePredictionPacket::ID, new CorrectPlayerMovePredictionCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}