<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\ClientboundMapItemDataCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\MapInfoRequestCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\ModalFormResponseCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\NetworkChunkPublisherUpdateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\Serializer\UpdateAttributeSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v534\StartGameCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundMapItemDataPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\FeatureRegistryPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\MapInfoRequestPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ModalFormResponsePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\NetworkChunkPublisherUpdatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StartGamePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol534 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol544::buildCodecType()->fork();
        $codec->override(UpdateAttribute::class, new UpdateAttributeSerializer());
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol544::build()->fork(ProtocolVersion::v534, $mc?->__toString() ?? "1.19.10")
            ->remove(FeatureRegistryPacket::ID)
            ->override(NetworkChunkPublisherUpdatePacket::ID, new NetworkChunkPublisherUpdateCodec())
            ->override(StartGamePacket::ID, new StartGameCodec())
            ->override(ClientboundMapItemDataPacket::ID, new ClientboundMapItemDataCodec())
            ->override(MapInfoRequestPacket::ID, new MapInfoRequestCodec())
            ->override(ModalFormResponsePacket::ID, new ModalFormResponseCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}