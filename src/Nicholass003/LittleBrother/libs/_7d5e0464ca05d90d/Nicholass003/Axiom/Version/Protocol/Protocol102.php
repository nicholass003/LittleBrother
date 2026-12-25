<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\BlockPickRequestPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\CommandBlockUpdatePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\PacketIds;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\PlaySoundPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\SetTitlePacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Packet\Transition\StopSoundPacket;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_7d5e0464ca05d90d\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol102 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol105::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol105::build()->fork(ProtocolVersion::v102, $mc?->__toString() ?? "1.0.4")
            ->remove(BlockPickRequestPacket::ID)
            ->remove(CommandBlockUpdatePacket::ID)
            ->remove(PlaySoundPacket::ID)
            ->remove(StopSoundPacket::ID)
            ->remove(SetTitlePacket::ID)
            ->remap(PacketIds::USE_ITEM, 35)
            ->remap(PacketIds::PLAYER_ACTION, 36)
            ->remap(PacketIds::HURT_ARMOR, 38)
            ->remap(PacketIds::SET_ENTITY_DATA, 39)
            ->remap(PacketIds::SET_ENTITY_MOTION, 40)
            ->remap(PacketIds::SET_ENTITY_LINK, 41)
            ->remap(PacketIds::SET_HEALTH, 42)
            ->remap(PacketIds::SET_SPAWN_POSITION, 43)
            ->remap(PacketIds::ANIMATE, 44)
            ->remap(PacketIds::RESPAWN, 45)
            ->remap(PacketIds::DROP_ITEM, 46)
            ->remap(PacketIds::INVENTORY_ACTION, 47)
            ->remap(PacketIds::CONTAINER_OPEN, 48)
            ->remap(PacketIds::CONTAINER_CLOSE, 49)
            ->remap(PacketIds::CONTAINER_SET_SLOT, 50)
            ->remap(PacketIds::CONTAINER_SET_DATA, 51)
            ->remap(PacketIds::CONTAINER_SET_CONTENT, 52)
            ->remap(PacketIds::CRAFTING_DATA, 53)
            ->remap(PacketIds::CRAFTING_EVENT, 54)
            ->remap(PacketIds::ADVENTURE_SETTINGS, 55)
            ->remap(PacketIds::BLOCK_ENTITY_DATA, 56)
            ->remap(PacketIds::PLAYER_INPUT, 57)
            ->remap(PacketIds::FULL_CHUNK_DATA, 58)
            ->remap(PacketIds::SET_COMMANDS_ENABLED, 59)
            ->remap(PacketIds::SET_DIFFICULTY, 60)
            ->remap(PacketIds::CHANGE_DIMENSION, 61)
            ->remap(PacketIds::SET_PLAYER_GAME_TYPE, 62)
            ->remap(PacketIds::PLAYER_LIST, 63)
            ->remap(PacketIds::EVENT, 64)
            ->remap(PacketIds::SPAWN_EXPERIENCE_ORB, 65)
            ->remap(PacketIds::CLIENTBOUND_MAP_ITEM_DATA, 66)
            ->remap(PacketIds::MAP_INFO_REQUEST, 67)
            ->remap(PacketIds::REQUEST_CHUNK_RADIUS, 68)
            ->remap(PacketIds::CHUNK_RADIUS_UPDATED, 69)
            ->remap(PacketIds::ITEM_FRAME_DROP_ITEM, 70)
            ->remap(PacketIds::REPLACE_ITEM_IN_SLOT, 71)
            ->remap(PacketIds::GAME_RULES_CHANGED, 72)
            ->remap(PacketIds::CAMERA, 73)
            ->remap(PacketIds::ADD_ITEM, 74)
            ->remap(PacketIds::BOSS_EVENT, 75)
            ->remap(PacketIds::SHOW_CREDITS, 76)
            ->remap(PacketIds::AVAILABLE_COMMANDS, 77)
            ->remap(PacketIds::COMMAND_STEP, 78)
            ->remap(PacketIds::UPDATE_TRADE, 79)
            ->remap(PacketIds::RESOURCE_PACK_DATA_INFO, 80)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_DATA, 81)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_REQUEST, 82)
            ->remap(PacketIds::TRANSFER, 83)
            ->remap(PacketIds::PLAYER_FALL, 37);
    }
}