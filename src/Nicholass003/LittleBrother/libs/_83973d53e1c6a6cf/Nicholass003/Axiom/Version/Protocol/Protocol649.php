<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\Protocol;

use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecBuilder;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v649\ItemFrameDropItemCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v649\LecternUpdateCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v649\MobEffectCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v649\PlayerAuthInputCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v649\ResourcePacksInfoCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Codec\v649\SetActorMotionCodec;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ItemFrameDropItemPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\LecternUpdatePacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\MobEffectPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\PlayerAuthInputPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\ResourcePacksInfoPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Packet\SetActorMotionPacket;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\MinecraftVersionNetwork;
use Nicholass003\LittleBrother\libs\_83973d53e1c6a6cf\Nicholass003\Axiom\Version\ProtocolVersion;

class Protocol649 implements ProtocolInterface{

    public static function buildCodecType() : CodecType{
        return Protocol662::buildCodecType()->fork();
    }

    public static function build(?MinecraftVersionNetwork $mc = null) : CodecBuilder{
        return Protocol662::build()->fork(ProtocolVersion::v649, $mc?->__toString() ?? "1.20.60")
            ->register(ItemFrameDropItemPacket::ID, new ItemFrameDropItemCodec())
            ->override(LecternUpdatePacket::ID, new LecternUpdateCodec())
            ->override(MobEffectPacket::ID, new MobEffectCodec())
            ->override(PlayerAuthInputPacket::ID, new PlayerAuthInputCodec())
            ->override(ResourcePacksInfoPacket::ID, new ResourcePacksInfoCodec())
            ->override(SetActorMotionPacket::ID, new SetActorMotionCodec());
    }
}