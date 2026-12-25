<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\AddActorCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\AddPlayerCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\CameraInstructionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\ChangeDimensionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\CorrectPlayerMovePredictionCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\DisconnectCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\EditorNetworkCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\InventoryContentCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\InventorySlotCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\MobArmorEquipmentCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\PlayerArmorDamageCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Camera\CameraPresetSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Camera\CameraSetInstructionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\EntityLinkSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\FullContainerNameSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\CraftRecipeAutoStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\CraftRecipeStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\CreativeCreateStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\GrindstoneStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\ItemStackRequestSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\LoomStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\PlaceIntoBundleStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\StackRequest\TakeFromBundleStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\Inventory\UseItemTransactionDataSerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\ResourcePack\BehaviorPackInfoEntrySerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\Serializer\ResourcePack\ResourcePackInfoEntrySerializer;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\SetActorLinkCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\SetTitleCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\v686\StopSoundCodec;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera\CameraPreset;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Camera\CameraSetInstruction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\EntityLink;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\FullContainerName;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeAutoStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftRecipeStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CreativeCreateStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\GrindstoneStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\LoomStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\PlaceIntoBundleStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\TakeFromBundleStackRequestAction;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\Inventory\UseItemTransactionData;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\BehaviorPackInfoEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Data\Type\ResourcePack\ResourcePackInfoEntry;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AddActorPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\AddPlayerPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\CameraInstructionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ChangeDimensionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\CorrectPlayerMovePredictionPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\CurrentStructureFeaturePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\DisconnectPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\EditorNetworkPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\InventoryContentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\InventorySlotPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\JigsawStructureDataPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\MobArmorEquipmentPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\PlayerArmorDamagePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ServerboundDiagnosticsPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\ServerboundLoadingScreenPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\SetActorLinkPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\SetTitlePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\StopSoundPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol686 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol712::buildCodecType()->fork();
        $codec->override(CameraPreset::class, new CameraPresetSerializer());
        $codec->override(CameraSetInstruction::class, new CameraSetInstructionSerializer());
        $codec->override(CraftRecipeStackRequestAction::class, new CraftRecipeStackRequestActionSerializer());
        $codec->override(CreativeCreateStackRequestAction::class, new CreativeCreateStackRequestActionSerializer());
        $codec->override(GrindstoneStackRequestAction::class, new GrindstoneStackRequestActionSerializer());
        $codec->override(LoomStackRequestAction::class, new LoomStackRequestActionSerializer());
        $codec->override(CraftRecipeAutoStackRequestAction::class, new CraftRecipeAutoStackRequestActionSerializer());
        $codec->override(ItemStackRequest::class, new ItemStackRequestSerializer());
        $codec->override(FullContainerName::class, new FullContainerNameSerializer());
        $codec->override(ResourcePackInfoEntry::class, new ResourcePackInfoEntrySerializer());
        $codec->override(BehaviorPackInfoEntry::class, new BehaviorPackInfoEntrySerializer());
        $codec->override(UseItemTransactionData::class, new UseItemTransactionDataSerializer());
        $codec->register(PlaceIntoBundleStackRequestAction::class, new PlaceIntoBundleStackRequestActionSerializer());
        $codec->register(TakeFromBundleStackRequestAction::class, new TakeFromBundleStackRequestActionSerializer());
        $codec->register(EntityLink::class, new EntityLinkSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol712::build()->fork(ProtocolVersion::v686, $mc?->__toString() ?? "1.21.2")
            ->remove(CurrentStructureFeaturePacket::ID)
            ->remove(JigsawStructureDataPacket::ID)
            ->remove(ServerboundDiagnosticsPacket::ID)
            ->remove(ServerboundLoadingScreenPacket::ID)
            ->override(CameraInstructionPacket::ID, new CameraInstructionCodec())
            ->override(ChangeDimensionPacket::ID, new ChangeDimensionCodec())
            ->override(CorrectPlayerMovePredictionPacket::ID, new CorrectPlayerMovePredictionCodec())
            ->override(DisconnectPacket::ID, new DisconnectCodec())
            ->override(EditorNetworkPacket::ID, new EditorNetworkCodec())
            ->override(InventoryContentPacket::ID, new InventoryContentCodec())
            ->override(InventorySlotPacket::ID, new InventorySlotCodec())
            ->override(MobArmorEquipmentPacket::ID, new MobArmorEquipmentCodec())
            ->override(PlayerArmorDamagePacket::ID, new PlayerArmorDamageCodec())
            ->override(SetTitlePacket::ID, new SetTitleCodec())
            ->override(StopSoundPacket::ID, new StopSoundCodec())
            ->override(AddActorPacket::ID, new AddActorCodec())
            ->override(AddPlayerPacket::ID, new AddPlayerCodec())
            ->override(SetActorLinkPacket::ID, new SetActorLinkCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}