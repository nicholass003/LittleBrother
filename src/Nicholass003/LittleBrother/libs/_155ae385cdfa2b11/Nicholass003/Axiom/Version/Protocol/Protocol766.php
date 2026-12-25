<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\BossEventCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\CameraAimAssistPresetsCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\CommandBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\CreativeContentCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\ItemRegistryCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\AbilitiesLayerSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\Camera\CameraAimAssistCategoriesSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\Camera\CameraAimAssistPresetSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\Camera\CameraPresetSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\Inventory\CreativeItemEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\ItemTableEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\ItemTypeEntrySerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\Serializer\Structure\StructureEditorDataSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v766\StartGameCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\AbilitiesLayer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Camera\CameraAimAssistCategories;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Camera\CameraAimAssistPreset;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Camera\CameraPreset;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Inventory\CreativeItemEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemTableEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemTypeEntry;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\Structure\StructureEditorData;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\BossEventPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\CameraAimAssistPresetsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientCameraAimAssistPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ClientMovementPredictionSyncPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\CommandBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\CreativeContentPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\ItemRegistryPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\StartGamePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol766 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol776::buildCodecType()->fork();
        $codec->override(StructureEditorData::class, new StructureEditorDataSerializer());
        $codec->override(CameraAimAssistPreset::class, new CameraAimAssistPresetSerializer());
        $codec->override(CreativeItemEntry::class, new CreativeItemEntrySerializer());
        $codec->override(ItemTypeEntry::class, new ItemTypeEntrySerializer());
        $codec->override(AbilitiesLayer::class, new AbilitiesLayerSerializer());
        $codec->override(CameraPreset::class, new CameraPresetSerializer());
        $codec->register(CameraAimAssistCategories::class, new CameraAimAssistCategoriesSerializer());
        $codec->register(ItemTableEntry::class, new ItemTableEntrySerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol776::build()->fork(ProtocolVersion::v766, $mc?->__toString() ?? "1.21.50")
            ->remove(ClientCameraAimAssistPacket::ID)
            ->remove(ClientMovementPredictionSyncPacket::ID)
            ->override(BossEventPacket::ID, new BossEventCodec())
            ->override(CommandBlockUpdatePacket::ID, new CommandBlockUpdateCodec())
            ->override(CameraAimAssistPresetsPacket::ID, new CameraAimAssistPresetsCodec())
            ->override(CreativeContentPacket::ID, new CreativeContentCodec())
            ->override(ItemRegistryPacket::ID, new ItemRegistryCodec())
            ->override(StartGamePacket::ID, new StartGameCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}