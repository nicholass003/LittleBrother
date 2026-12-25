<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\AddActorCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\AnimateCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ClientboundMatchmakingStateCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ClientboundPlayAudioContentCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ClientboundStonecutterSetRecipeCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ClientboundUpdateSoundDataCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\LevelChunkCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\PartyChangedCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\PlayerListCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributeEnvironmentNoiseTransitionSettingsSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributeEnvironmentPayloadSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributeEnvironmentTransitionSettingsSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributeLayerSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributesRemoveEnvironmentSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributesUpdateEnvironmentSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Attribute\AttributeUpdateLayerSettingsSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\AttributeEnvironmentSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\DimensionDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\EntityDiagnosticTimingInfoSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Inventory\ItemInteractionDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Inventory\ReleaseItemTransactionDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Inventory\StackRequest\CraftReservedStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Inventory\StackRequest\ItemStackRequestSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Inventory\UseItemOnEntityTransactionDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\LevelSettingsDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Map\MapTrackedObjectSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\MatchmakingStateOptionsSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\PassengerOfBlockDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\PlayerPartyInfoSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Skin\SkinDataSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Sound\AudioContentRegistrationEntrySerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\Serializer\Sound\SoundDataEventSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ServerboundCursorItemDragCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ServerboundDiagnosticsCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ServerboundMatchmakingCancelCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ServerboundRegisterAudioContentCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\ServerboundStonecutterSetRecipeCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v2225\SetPassengerOfBlockCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeEnvironment;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeEnvironmentNoiseTransitionSettings;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeEnvironmentPayload;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransitionSettings;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeLayer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributesRemoveEnvironment;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributesUpdateEnvironment;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\AttributeUpdateLayerSettings;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\DimensionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\EntityDiagnosticTimingInfo;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\ReleaseItemTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftReservedStackRequestAction;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\UseItemOnEntityTransactionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ItemInteractionData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\LevelSettingsData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Map\MapTrackedObject;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\MatchmakingStateOptions;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\PassengerOfBlockData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\PlayerPartyInfo;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Sound\AudioContentRegistrationEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Sound\SoundDataEvent;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AddActorPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AnimatePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ClientboundMatchmakingStatePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ClientboundPlayAudioContentPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ClientboundStonecutterSetRecipePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ClientboundUpdateSoundDataPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\LevelChunkPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PartyChangedPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PlayerListPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ServerboundCursorItemDragPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ServerboundDiagnosticsPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ServerboundMatchmakingCancelPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ServerboundRegisterAudioContentPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ServerboundStonecutterSetRecipePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\SetPassengerOfBlockPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol2225 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol2193::buildCodecType()->fork();
        $codec->override(SkinData::class, new SkinDataSerializer());
        $codec->override(SoundDataEvent::class, new SoundDataEventSerializer());
        $codec->override(AttributeEnvironment::class, new AttributeEnvironmentSerializer());
        $codec->override(AttributeLayer::class, new AttributeLayerSerializer());
        $codec->override(AttributeUpdateLayerSettings::class, new AttributeUpdateLayerSettingsSerializer());
        $codec->override(AttributesRemoveEnvironment::class, new AttributesRemoveEnvironmentSerializer());
        $codec->override(AttributesUpdateEnvironment::class, new AttributesUpdateEnvironmentSerializer());
        $codec->override(DimensionData::class, new DimensionDataSerializer());
        $codec->override(EntityDiagnosticTimingInfo::class, new EntityDiagnosticTimingInfoSerializer());
        $codec->override(LevelSettingsData::class, new LevelSettingsDataSerializer());
        $codec->override(MapTrackedObject::class, new MapTrackedObjectSerializer());
        $codec->override(ItemInteractionData::class, new ItemInteractionDataSerializer());
        $codec->override(ReleaseItemTransactionData::class, new ReleaseItemTransactionDataSerializer());
        $codec->override(UseItemOnEntityTransactionData::class, new UseItemOnEntityTransactionDataSerializer());
        $codec->override(ItemStackRequest::class, new ItemStackRequestSerializer());
        $codec->register(CraftReservedStackRequestAction::class, new CraftReservedStackRequestActionSerializer());
        $codec->register(PassengerOfBlockData::class, new PassengerOfBlockDataSerializer());
        $codec->register(PlayerPartyInfo::class, new PlayerPartyInfoSerializer());
        $codec->register(MatchmakingStateOptions::class, new MatchmakingStateOptionsSerializer());
        $codec->register(AudioContentRegistrationEntry::class, new AudioContentRegistrationEntrySerializer());
        $codec->register(AttributeEnvironmentPayload::class, new AttributeEnvironmentPayloadSerializer());
        $codec->register(AttributeEnvironmentTransitionSettings::class, new AttributeEnvironmentTransitionSettingsSerializer());
        $codec->register(AttributeEnvironmentNoiseTransitionSettings::class, new AttributeEnvironmentNoiseTransitionSettingsSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol2193::build($mc)->fork(ProtocolVersion::v2225, $mc?->__toString() ?? "1.26.60")
            ->overrideCodecType(self::buildCodecType())
            ->override(AddActorPacket::ID, new AddActorCodec())
            ->override(AddPlayerPacket::ID, new AddPlayerCodec())
            ->override(AnimatePacket::ID, new AnimateCodec())
            ->override(ClientboundUpdateSoundDataPacket::ID, new ClientboundUpdateSoundDataCodec())
            ->override(LevelChunkPacket::ID, new LevelChunkCodec())
            ->override(PartyChangedPacket::ID, new PartyChangedCodec())
            ->override(PlayerListPacket::ID, new PlayerListCodec())
            ->override(ServerboundDiagnosticsPacket::ID, new ServerboundDiagnosticsCodec())
            ->register(ClientboundMatchmakingStatePacket::ID, new ClientboundMatchmakingStateCodec())
            ->register(ClientboundPlayAudioContentPacket::ID, new ClientboundPlayAudioContentCodec())
            ->register(ClientboundStonecutterSetRecipePacket::ID, new ClientboundStonecutterSetRecipeCodec())
            ->register(ServerboundCursorItemDragPacket::ID, new ServerboundCursorItemDragCodec())
            ->register(ServerboundMatchmakingCancelPacket::ID, new ServerboundMatchmakingCancelCodec())
            ->register(ServerboundRegisterAudioContentPacket::ID, new ServerboundRegisterAudioContentCodec())
            ->register(ServerboundStonecutterSetRecipePacket::ID, new ServerboundStonecutterSetRecipeCodec())
            ->register(SetPassengerOfBlockPacket::ID, new SetPassengerOfBlockCodec());
    }
}