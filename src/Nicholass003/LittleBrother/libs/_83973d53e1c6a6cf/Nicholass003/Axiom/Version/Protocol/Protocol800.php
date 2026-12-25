<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\ResourcePacksInfoCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\Serializer\Camera\CameraPresetSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\Serializer\Camera\CameraSetInstructionSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\Serializer\PlayerMovementSettingsSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\Serializer\SubChunk\SubChunkPacketEntryCommonSerializer;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v800\SetMovementAuthorityCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraPreset;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\Camera\CameraSetInstruction;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\PlayerMovementSettingsData;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPacketEntryCommon;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PrimitiveShapesPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ResourcePacksInfoPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\SetMovementAuthorityPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol800 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol818::buildCodecType()->fork();
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        $codec->override(PlayerMovementSettingsData::class, new PlayerMovementSettingsSerializer());
        $codec->override(SubChunkPacketEntryCommon::class, new SubChunkPacketEntryCommonSerializer());
        $codec->override(CameraPreset::class, new CameraPresetSerializer());
        $codec->override(CameraSetInstruction::class, new CameraSetInstructionSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol818::build()->fork(ProtocolVersion::v800, $mc?->__toString() ?? "1.21.80")
            ->remove(PrimitiveShapesPacket::ID)
            ->register(SetMovementAuthorityPacket::ID, new SetMovementAuthorityCodec())
            ->override(ResourcePacksInfoPacket::ID, new ResourcePacksInfoCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}