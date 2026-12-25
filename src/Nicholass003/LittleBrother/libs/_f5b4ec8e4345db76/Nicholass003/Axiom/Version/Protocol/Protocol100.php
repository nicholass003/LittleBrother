<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v100\ItemFrameDropItemCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\ItemFrameDropItemPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\PacketIds;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\TransferPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\Transition\UpdateTradePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol100 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol101::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol101::build()->fork(ProtocolVersion::v100, $mc?->__toString() ?? "1.0.0")
            ->remove(UpdateTradePacket::ID)
            ->remove(TransferPacket::ID)
            ->override(ItemFrameDropItemPacket::ID, new ItemFrameDropItemCodec())
            ->remap(PacketIds::RESOURCE_PACK_DATA_INFO, 79)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_DATA, 80)
            ->remap(PacketIds::RESOURCE_PACK_CHUNK_REQUEST, 81);
    }
}