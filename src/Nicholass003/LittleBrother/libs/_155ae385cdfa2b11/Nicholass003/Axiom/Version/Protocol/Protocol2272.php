<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\ClientboundPackSettingsRemotePackCatalogCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\ClientboundPlayAudioContentCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\ClientboundShiftCollectionsCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\ClientboundTextureShiftCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\Attribute\AttributeValueAtmosphereSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\Attribute\AttributeValueColorValueSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\Attribute\AttributeValueLightingSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\Attribute\AttributeValueSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\ColorRgbSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\ManagedChatJoinInfoSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack\RemotePackDropdownOptionSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack\RemotePackSettingSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack\RemotePackSettingsLocalizationSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\RemotePack\RemotePackSettingsPackSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v2272\Serializer\ShiftCollectionSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeValue;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeValueAtmosphere;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeValueColorValue;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AttributeValueLighting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ColorRgb;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ManagedChatJoinInfo;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackDropdownOption;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSetting;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsLocalization;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\RemotePack\RemotePackSettingsPack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ShiftCollection;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundPackSettingsRemotePackCatalogPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundPlayAudioContentPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundShiftCollectionsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientboundTextureShiftPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\PacketIds;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol2272 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol2259::buildCodecType()->fork();
        $codec->override(ManagedChatJoinInfo::class, new ManagedChatJoinInfoSerializer());
        $codec->register(AttributeValueLighting::class, new AttributeValueLightingSerializer());
        $codec->register(AttributeValueAtmosphere::class, new AttributeValueAtmosphereSerializer());
        $codec->register(ShiftCollection::class, new ShiftCollectionSerializer());
        $codec->register(RemotePackDropdownOption::class, new RemotePackDropdownOptionSerializer());
        $codec->register(RemotePackSetting::class, new RemotePackSettingSerializer());
        $codec->register(RemotePackSettingsLocalization::class, new RemotePackSettingsLocalizationSerializer());
        $codec->register(RemotePackSettingsPack::class, new RemotePackSettingsPackSerializer());
        $codec->override(AttributeValue::class, new AttributeValueSerializer());
        $codec->register(ColorRgb::class, new ColorRgbSerializer());
        $codec->register(AttributeValueColorValue::class, new AttributeValueColorValueSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol2259::build($mc)->fork(ProtocolVersion::v2272, $mc?->__toString() ?? "1.27.0")
            ->overrideCodecType(self::buildCodecType())
            ->remove(PacketIds::MOTION_PREDICTION_HINTS)
            ->override(ClientboundPlayAudioContentPacket::ID, new ClientboundPlayAudioContentCodec())
            ->override(ClientboundTextureShiftPacket::ID, new ClientboundTextureShiftCodec())
            ->register(ClientboundPackSettingsRemotePackCatalogPacket::ID, new ClientboundPackSettingsRemotePackCatalogCodec())
            ->register(ClientboundShiftCollectionsPacket::ID, new ClientboundShiftCollectionsCodec());
    }
}