<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v776\ClientMovementPredictionSyncCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v776\LevelSoundEventCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v776\LevelSoundEventV1Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v776\LevelSoundEventV2Codec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Codec\v776\SetHudCodec;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\ClientMovementPredictionSyncPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\LevelSoundEventPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\LevelSoundEventV1Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\LevelSoundEventV2Packet;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PlayerUpdateEntityOverridesPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\PlayerVideoCapturePacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\SetHudPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Packet\UpdateClientOptionsPacket;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_f5b4ec8e4345db76\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol776 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol786::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol786::build()->fork(ProtocolVersion::v776, $mc?->__toString() ?? "1.21.60")
            ->remove(PlayerUpdateEntityOverridesPacket::ID)
            ->remove(PlayerVideoCapturePacket::ID)
            ->remove(UpdateClientOptionsPacket::ID)
            ->register(LevelSoundEventV1Packet::ID, new LevelSoundEventV1Codec())
            ->register(LevelSoundEventV2Packet::ID, new LevelSoundEventV2Codec())
            ->override(ClientMovementPredictionSyncPacket::ID, new ClientMovementPredictionSyncCodec())
            ->override(LevelSoundEventPacket::ID, new LevelSoundEventCodec())
            ->override(SetHudPacket::ID, new SetHudCodec());
    }
}