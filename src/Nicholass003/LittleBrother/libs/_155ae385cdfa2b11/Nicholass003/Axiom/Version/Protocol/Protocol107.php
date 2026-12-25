<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\AddItemEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\AnimateCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\BatchCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\ContainerOpenCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\ContainerSetContentCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\DisconnectCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\ExplodeCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\GameRulesChangedCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\InventoryActionCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\LoginCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\MoveEntityCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\MovePlayerCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\PlayerFallCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\ResourcePackStackCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\Serializer\ItemStackSerializer;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\SetTimeCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v107\StartGameCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Data\Type\ItemStack;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\AddBehaviorTreePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\AddItemEntityPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\AnimatePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\BatchPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ContainerOpenPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ContainerSetContentPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\DisconnectPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\EntityFallPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ExplodePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\GameRulesChangedPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\InventoryActionPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\LoginPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\MoveEntityPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\MovePlayerPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\PacketIds;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\PlayerFallPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\PurchaseReceiptPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ResourcePackStackPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\SetTimePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ShowStoreOfferPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\SimpleEventPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\StartGamePacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\UpdateEquipPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol107 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol113::buildCodecType()->fork();
        $codec->override(ItemStack::class, new ItemStackSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol113::build()->fork(ProtocolVersion::v107, $mc?->__toString() ?? "1.0.7")
            ->remove(EntityFallPacket::ID)
            ->remove(SimpleEventPacket::ID)
            ->remove(UpdateEquipPacket::ID)
            ->remove(AddBehaviorTreePacket::ID)
            ->remove(ShowStoreOfferPacket::ID)
            ->remove(PurchaseReceiptPacket::ID)
            ->override(LoginPacket::ID, new LoginCodec())
            ->override(DisconnectPacket::ID, new DisconnectCodec())
            ->override(ResourcePackStackPacket::ID, new ResourcePackStackCodec())
            ->override(SetTimePacket::ID, new SetTimeCodec())
            ->override(StartGamePacket::ID, new StartGameCodec())
            ->override(AddItemEntityPacket::ID, new AddItemEntityCodec())
            ->override(MoveEntityPacket::ID, new MoveEntityCodec())
            ->override(MovePlayerPacket::ID, new MovePlayerCodec())
            ->override(ExplodePacket::ID, new ExplodeCodec())
            ->override(AnimatePacket::ID, new AnimateCodec())
            ->override(InventoryActionPacket::ID, new InventoryActionCodec())
            ->override(ContainerOpenPacket::ID, new ContainerOpenCodec())
            ->override(ContainerSetContentPacket::ID, new ContainerSetContentCodec())
            ->override(GameRulesChangedPacket::ID, new GameRulesChangedCodec())
            ->register(PlayerFallPacket::ID, new PlayerFallCodec())
            ->override(BatchPacket::ID, new BatchCodec())
            ->overrideCodecType(self::buildCodecType())
            ->remap(PacketIds::RESOURCE_PACKS_INFO, 7)
            ->remap(PacketIds::RESOURCE_PACK_STACK, 8)
            ->remap(PacketIds::RESOURCE_PACK_CLIENT_RESPONSE, 9)
            ->remap(PacketIds::TEXT, 10)
            ->remap(PacketIds::SET_TIME, 11)
            ->remap(PacketIds::START_GAME, 12)
            ->remap(PacketIds::ADD_PLAYER, 13)
            ->remap(PacketIds::ADD_ENTITY, 14)
            ->remap(PacketIds::REMOVE_ENTITY, 15)
            ->remap(PacketIds::ADD_ITEM_ENTITY, 16)
            ->remap(PacketIds::ADD_HANGING_ENTITY, 17)
            ->remap(PacketIds::TAKE_ITEM_ENTITY, 18)
            ->remap(PacketIds::MOVE_ENTITY, 19)
            ->remap(PacketIds::MOVE_PLAYER, 20)
            ->remap(PacketIds::RIDER_JUMP, 21)
            ->remap(PacketIds::REMOVE_BLOCK, 22)
            ->remap(PacketIds::UPDATE_BLOCK, 23)
            ->remap(PacketIds::ADD_PAINTING, 24)
            ->remap(PacketIds::EXPLODE, 25)
            ->remap(PacketIds::LEVEL_SOUND_EVENT, 26)
            ->remap(PacketIds::LEVEL_EVENT, 27)
            ->remap(PacketIds::BLOCK_EVENT, 28)
            ->remap(PacketIds::ENTITY_EVENT, 29)
            ->remap(PacketIds::MOB_EFFECT, 30)
            ->remap(PacketIds::UPDATE_ATTRIBUTES, 31)
            ->remap(PacketIds::MOB_EQUIPMENT, 32)
            ->remap(PacketIds::MOB_ARMOR_EQUIPMENT, 33)
            ->remap(PacketIds::INTERACT, 34)
            ->remap(PacketIds::BLOCK_PICK_REQUEST, 35)
            ->remap(PacketIds::USE_ITEM, 36)
            ->remap(PacketIds::PLAYER_ACTION, 37)
            ->remap(PacketIds::HURT_ARMOR, 39)
            ->remap(PacketIds::SET_ENTITY_DATA, 40)
            ->remap(PacketIds::SET_ENTITY_MOTION, 41)
            ->remap(PacketIds::SET_ENTITY_LINK, 42)
            ->remap(PacketIds::SET_HEALTH, 43)
            ->remap(PacketIds::SET_SPAWN_POSITION, 44)
            ->remap(PacketIds::ANIMATE, 45)
            ->remap(PacketIds::RESPAWN, 46)
            ->remap(PacketIds::DROP_ITEM, 47)
            ->remap(PacketIds::INVENTORY_ACTION, 48)
            ->remap(PacketIds::CONTAINER_OPEN, 49)
            ->remap(PacketIds::CONTAINER_CLOSE, 50)
            ->remap(PacketIds::CONTAINER_SET_SLOT, 51)
            ->remap(PacketIds::CONTAINER_SET_DATA, 52)
            ->remap(PacketIds::CONTAINER_SET_CONTENT, 53)
            ->remap(PacketIds::CRAFTING_DATA, 54)
            ->remap(PacketIds::CRAFTING_EVENT, 55)
            ->remap(PacketIds::ADVENTURE_SETTINGS, 56)
            ->remap(PacketIds::BLOCK_ENTITY_DATA, 57)
            ->remap(PacketIds::PLAYER_INPUT, 58)
            ->remap(PacketIds::FULL_CHUNK_DATA, 59)
            ->remap(PacketIds::SET_COMMANDS_ENABLED, 60)
            ->remap(PacketIds::SET_DIFFICULTY, 61)
            ->remap(PacketIds::CHANGE_DIMENSION, 62)
            ->remap(PacketIds::SET_PLAYER_GAME_TYPE, 63)
            ->remap(PacketIds::PLAYER_LIST, 64)
            ->remap(PacketIds::RESOURCE_PACK_DATA_INFO, 82)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_DATA, 83)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_REQUEST, 84)
            ->remap(PacketIds::TRANSFER, 85)
            ->remap(PacketIds::PLAY_SOUND, 86)
            ->remap(PacketIds::STOP_SOUND, 87)
            ->remap(PacketIds::SET_TITLE, 88)
            ->remap(PacketIds::BATCH, 6)
            ->remap(PacketIds::PLAYER_FALL, 38);
    }
}