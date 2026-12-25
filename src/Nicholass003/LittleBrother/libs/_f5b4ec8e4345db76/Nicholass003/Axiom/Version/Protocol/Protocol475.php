<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475\AddVolumeEntityCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475\BossEventCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475\LevelChunkCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475\Serializer\Inventory\StackRequest\ItemStackRequestSerializer;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475\SubChunkCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v475\SubChunkRequestCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\AddVolumeEntityPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\BossEventPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\CodeBuilderSourcePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\LevelChunkPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PlayerStartItemCooldownPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ScriptMessagePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\SubChunkPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\SubChunkRequestPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol475 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        $codec = Protocol486::buildCodecType()->fork();
        $codec->override(ItemStackRequest::class, new ItemStackRequestSerializer());
        return $codec;
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol486::build()->fork(ProtocolVersion::v475, $mc?->__toString() ?? "1.18.0")
            ->remove(PlayerStartItemCooldownPacket::ID)
            ->remove(ScriptMessagePacket::ID)
            ->remove(CodeBuilderSourcePacket::ID)
            ->override(AddVolumeEntityPacket::ID, new AddVolumeEntityCodec())
            ->override(BossEventPacket::ID, new BossEventCodec())
            ->override(LevelChunkPacket::ID, new LevelChunkCodec())
            ->override(SubChunkPacket::ID, new SubChunkCodec())
            ->override(SubChunkRequestPacket::ID, new SubChunkRequestCodec())
            ->overrideCodecType(self::buildCodecType());
    }
}