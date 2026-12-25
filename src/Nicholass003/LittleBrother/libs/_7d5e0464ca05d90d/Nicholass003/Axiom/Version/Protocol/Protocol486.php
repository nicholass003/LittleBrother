<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486\AddVolumeEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486\RemoveVolumeEntityCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486\Serializer\Structure\StructureSettingsSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v486\SpawnParticleEffectCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Structure\StructureSettings;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AddVolumeEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AgentActionEventPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ChangeMobPropertyPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\DimensionDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\RemoveVolumeEntityPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\SpawnParticleEffectPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\TickingAreasLoadStatusPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol486 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol503::buildCodecType()->fork();
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        $codec->override(StructureSettings::class, new StructureSettingsSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol503::build()->fork(ProtocolVersion::v486, $mc?->__toString() ?? "1.18.10")
            ->remove(TickingAreasLoadStatusPacket::ID)
            ->remove(DimensionDataPacket::ID)
            ->remove(AgentActionEventPacket::ID)
            ->remove(ChangeMobPropertyPacket::ID)
            ->override(SpawnParticleEffectPacket::ID, new SpawnParticleEffectCodec())
            ->override(RemoveVolumeEntityPacket::ID, new RemoveVolumeEntityCodec())
            ->override(AddVolumeEntityPacket::ID, new AddVolumeEntityCodec())
            ->override(AddPlayerPacket::ID, new AddPlayerCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}