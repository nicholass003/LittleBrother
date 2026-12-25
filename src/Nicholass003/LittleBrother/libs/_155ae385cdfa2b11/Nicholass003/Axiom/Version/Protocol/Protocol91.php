<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v91\FullChunkDataCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v91\ReplaceSelectedItemCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Codec\v91\UseItemCodec;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\FullChunkDataPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\PacketIds;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\PlayerFallPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ReplaceItemInSlotPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ReplaceSelectedItemPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\ShowCreditsPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Packet\Transition\UseItemPacket;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_155ae385cdfa2b11\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol91 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol92::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol92::build()->fork(ProtocolVersion::v91, $mc?->__toString() ?? "0.16.0")
            ->remove(ReplaceItemInSlotPacket::ID)
            ->remove(ShowCreditsPacket::ID)
            ->remove(PlayerFallPacket::ID)
            ->override(UseItemPacket::ID, new UseItemCodec())
            ->override(FullChunkDataPacket::ID, new FullChunkDataCodec())
            ->register(ReplaceSelectedItemPacket::ID, new ReplaceSelectedItemCodec())
            ->remap(PacketIds::HURT_ARMOR, 37)
            ->remap(PacketIds::SET_ENTITY_DATA, 38)
            ->remap(PacketIds::SET_ENTITY_MOTION, 39)
            ->remap(PacketIds::SET_ENTITY_LINK, 40)
            ->remap(PacketIds::SET_HEALTH, 41)
            ->remap(PacketIds::SET_SPAWN_POSITION, 42)
            ->remap(PacketIds::ANIMATE, 43)
            ->remap(PacketIds::RESPAWN, 44)
            ->remap(PacketIds::DROP_ITEM, 45)
            ->remap(PacketIds::INVENTORY_ACTION, 46)
            ->remap(PacketIds::CONTAINER_OPEN, 47)
            ->remap(PacketIds::CONTAINER_CLOSE, 48)
            ->remap(PacketIds::CONTAINER_SET_SLOT, 49)
            ->remap(PacketIds::CONTAINER_SET_DATA, 50)
            ->remap(PacketIds::CONTAINER_SET_CONTENT, 51)
            ->remap(PacketIds::CRAFTING_DATA, 52)
            ->remap(PacketIds::CRAFTING_EVENT, 53)
            ->remap(PacketIds::ADVENTURE_SETTINGS, 54)
            ->remap(PacketIds::BLOCK_ENTITY_DATA, 55)
            ->remap(PacketIds::PLAYER_INPUT, 56)
            ->remap(PacketIds::FULL_CHUNK_DATA, 57)
            ->remap(PacketIds::SET_COMMANDS_ENABLED, 58)
            ->remap(PacketIds::SET_DIFFICULTY, 59)
            ->remap(PacketIds::CHANGE_DIMENSION, 60)
            ->remap(PacketIds::SET_PLAYER_GAME_TYPE, 61)
            ->remap(PacketIds::PLAYER_LIST, 62)
            ->remap(PacketIds::EVENT, 63)
            ->remap(PacketIds::SPAWN_EXPERIENCE_ORB, 64)
            ->remap(PacketIds::CLIENTBOUND_MAP_ITEM_DATA, 65)
            ->remap(PacketIds::MAP_INFO_REQUEST, 66)
            ->remap(PacketIds::REQUEST_CHUNK_RADIUS, 67)
            ->remap(PacketIds::CHUNK_RADIUS_UPDATED, 68)
            ->remap(PacketIds::ITEM_FRAME_DROP_ITEM, 69)
            ->remap(PacketIds::GAME_RULES_CHANGED, 71)
            ->remap(PacketIds::CAMERA, 72)
            ->remap(PacketIds::ADD_ITEM, 73)
            ->remap(PacketIds::BOSS_EVENT, 74)
            ->remap(PacketIds::AVAILABLE_COMMANDS, 75)
            ->remap(PacketIds::COMMAND_STEP, 76)
            ->remap(PacketIds::RESOURCE_PACK_DATA_INFO, 77)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_DATA, 78)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_REQUEST, 79)
            ->remap(PacketIds::REPLACE_SELECTED_ITEM, 70);
    }
}