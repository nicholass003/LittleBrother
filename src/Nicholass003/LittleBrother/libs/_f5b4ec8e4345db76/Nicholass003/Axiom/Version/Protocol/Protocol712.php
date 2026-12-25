<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\EmoteCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\InventoryContentCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\InventorySlotCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\ResourcePacksInfoCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\Serializer\Camera\CameraPresetSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\Serializer\Inventory\FullContainerNameSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\Serializer\ResourcePack\BehaviorPackInfoEntrySerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\Serializer\UpdateAttributeSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v712\TransferCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Camera\CameraPreset;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Entity\UpdateAttribute;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\FullContainerName;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\CameraAimAssistPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ContainerRegistryCleanupPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\EmotePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\InventoryContentPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\InventorySlotPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ResourcePacksInfoPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\TransferPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol712 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol729::buildCodecType()->fork();
        $codec->override(UpdateAttribute::class, new UpdateAttributeSerializer());
        $codec->override(CameraPreset::class, new CameraPresetSerializer());
        $codec->override(FullContainerName::class, new FullContainerNameSerializer());
        $codec->register(BehaviorPackInfoEntry::class, new BehaviorPackInfoEntrySerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol729::build()->fork(ProtocolVersion::v712, $mc?->__toString() ?? "1.21.20")
            ->remove(CameraAimAssistPacket::ID)
            ->remove(ContainerRegistryCleanupPacket::ID)
            ->override(EmotePacket::ID, new EmoteCodec())
            ->override(InventoryContentPacket::ID, new InventoryContentCodec())
            ->override(InventorySlotPacket::ID, new InventorySlotCodec())
            ->override(ResourcePacksInfoPacket::ID, new ResourcePacksInfoCodec())
            ->override(TransferPacket::ID, new TransferCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}