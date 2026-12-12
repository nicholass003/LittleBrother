<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\ChatCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\ClientboundMusicPlaybackFailureCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\ClientboundOnlineMusicPlaybackResponseCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\ClientboundPlayAudioContentCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\CommandBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\NetworkSettingsCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\PlaySoundCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\PlayerToggleArmorVisibilityRequestCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\ResourcePackStackCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Attribute\AttributeValueFloatSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Attribute\AttributeValueStringSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\AttributeEnvironmentSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Chat\ChatFormattingSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Chat\SignedChatSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Command\CommandOutputMessageSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\DataStore\DataStoreChangeSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\DataStore\DataStoreUpdateSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Inventory\StackRequest\CraftDiscPressStackRequestActionSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Inventory\StackRequest\ItemStackRequestSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\ManagedChatJoinInfoSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\MusicPlaybackFailureEntrySerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\PassengerOfBlockDataSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\ServerJoinInformationSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\Sound\SoundAttachOptionsSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\Serializer\TransferPlayerUIOptionsSerializer;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\ServerboundRequestOnlineMusicPlaybackCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\StructureBlockUpdateCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\TextCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\TransferCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\VirtualContainerCloseCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Codec\v2259\VirtualContainerOpenCodec;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\AttributeEnvironment;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\AttributeValueFloat;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\AttributeValueString;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Chat\ChatFormatting;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Chat\SignedChat;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Command\CommandOutputMessage;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\DataStore\DataStoreChange;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\DataStore\DataStoreUpdate;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\CraftDiscPressStackRequestAction;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\ManagedChatJoinInfo;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\MusicPlaybackFailureEntry;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\PassengerOfBlockData;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\ServerJoinInformation;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\Sound\SoundAttachOptions;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Data\Type\TransferPlayerUIOptions;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ChatPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ClientboundMusicPlaybackFailurePacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ClientboundOnlineMusicPlaybackResponsePacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ClientboundPlayAudioContentPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\CommandBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\NetworkSettingsPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\PacketIds;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\PlaySoundPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\PlayerToggleArmorVisibilityRequestPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ResourcePackStackPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\ServerboundRequestOnlineMusicPlaybackPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\StructureBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\TextPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\TransferPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\VirtualContainerClosePacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Packet\VirtualContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_623fde807d313139\Nicholass003\Axiom\Version\ProtocolVersion;

/**
 * Bedrock 1.26.70 (protocol 2259), based on the axolotl-pm/bedrockprotocol 1.26.60 -> 1.26.70 patch series.
 */
class Protocol2259 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol2225::buildCodecType()->fork();
        $codec->override(AttributeEnvironment::class, new AttributeEnvironmentSerializer());
        $codec->override(AttributeValueFloat::class, new AttributeValueFloatSerializer());
        $codec->override(PassengerOfBlockData::class, new PassengerOfBlockDataSerializer());
        $codec->override(ServerJoinInformation::class, new ServerJoinInformationSerializer());
        $codec->override(CommandOutputMessage::class, new CommandOutputMessageSerializer());
        $codec->override(DataStoreChange::class, new DataStoreChangeSerializer());
        $codec->override(DataStoreUpdate::class, new DataStoreUpdateSerializer());
        $codec->override(ItemStackRequest::class, new ItemStackRequestSerializer());
        $codec->register(AttributeValueString::class, new AttributeValueStringSerializer());
        $codec->register(CraftDiscPressStackRequestAction::class, new CraftDiscPressStackRequestActionSerializer());
        $codec->register(TransferPlayerUIOptions::class, new TransferPlayerUIOptionsSerializer());
        $codec->register(ManagedChatJoinInfo::class, new ManagedChatJoinInfoSerializer());
        $codec->register(SoundAttachOptions::class, new SoundAttachOptionsSerializer());
        $codec->register(SignedChat::class, new SignedChatSerializer());
        $codec->register(ChatFormatting::class, new ChatFormattingSerializer());
        $codec->register(MusicPlaybackFailureEntry::class, new MusicPlaybackFailureEntrySerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol2225::build($mc)->fork(ProtocolVersion::v2259, $mc?->__toString() ?? "1.26.70")
            ->overrideCodecType(self::buildCodecType())
            ->remove(PacketIds::ADD_VOLUME_ENTITY)
            ->remove(PacketIds::REMOVE_VOLUME_ENTITY)
            ->override(ClientboundPlayAudioContentPacket::ID, new ClientboundPlayAudioContentCodec())
            ->override(CommandBlockUpdatePacket::ID, new CommandBlockUpdateCodec())
            ->override(NetworkSettingsPacket::ID, new NetworkSettingsCodec())
            ->override(PlaySoundPacket::ID, new PlaySoundCodec())
            ->override(ResourcePackStackPacket::ID, new ResourcePackStackCodec())
            ->override(StructureBlockUpdatePacket::ID, new StructureBlockUpdateCodec())
            ->override(TextPacket::ID, new TextCodec())
            ->override(TransferPacket::ID, new TransferCodec())
            ->register(ChatPacket::ID, new ChatCodec())
            ->register(ClientboundMusicPlaybackFailurePacket::ID, new ClientboundMusicPlaybackFailureCodec())
            ->register(ClientboundOnlineMusicPlaybackResponsePacket::ID, new ClientboundOnlineMusicPlaybackResponseCodec())
            ->register(PlayerToggleArmorVisibilityRequestPacket::ID, new PlayerToggleArmorVisibilityRequestCodec())
            ->register(ServerboundRequestOnlineMusicPlaybackPacket::ID, new ServerboundRequestOnlineMusicPlaybackCodec())
            ->register(VirtualContainerClosePacket::ID, new VirtualContainerCloseCodec())
            ->register(VirtualContainerOpenPacket::ID, new VirtualContainerOpenCodec());
    }
}